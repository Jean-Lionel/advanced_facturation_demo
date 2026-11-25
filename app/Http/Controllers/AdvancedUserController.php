<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Str;
use Illuminate\Validation\Rule;

class AdvancedUserController extends Controller
{
    public function index()
    {
        $this->ensureAdministrator();

        $users = User::with('roles')->orderBy('name')->paginate(15);

        return view('advanced.users.index', compact('users'));
    }

    public function create()
    {
        $this->ensureAdministrator();

        return view('advanced.users.create', [
            'user' => new User(),
            'roles' => Role::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $this->ensureAdministrator();

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role_id' => ['required', 'integer', 'exists:roles,id'],
            'can_access_advanced' => ['required', 'boolean'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'email_verified_at' => now(),
            'password' => Hash::make($validated['password']),
            'remember_token' => Str::random(60),
            'can_access_advanced' => $validated['can_access_advanced'],
        ]);
        $user->roles()->sync([$validated['role_id']]);

        return redirect()->route('advanced.users.index')->with('success', 'Le compte utilisateur a été créé.');
    }

    public function edit(User $user)
    {
        $this->ensureAdministrator();

        return view('advanced.users.edit', [
            'user' => $user->load('roles'),
            'roles' => Role::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, User $user)
    {
        $this->ensureAdministrator();

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role_id' => ['required', 'integer', 'exists:roles,id'],
            'can_access_advanced' => ['required', 'boolean'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->can_access_advanced = $validated['can_access_advanced'];
        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }
        $user->save();
        $user->roles()->sync([$validated['role_id']]);
        Cache::flush();

        return redirect()->route('advanced.users.index')->with('success', 'Le compte utilisateur a été mis à jour.');
    }

    private function ensureAdministrator()
    {
        $user = Auth::user();
        $isAdministrator = $user && ((int) $user->id === 1 || $user->roles()->where('name', 'ADMINISTRATEUR')->exists());

        abort_unless($isAdministrator, 403);
    }
}
