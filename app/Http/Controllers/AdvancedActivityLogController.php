<?php

namespace App\Http\Controllers;

use App\Models\AdvancedActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdvancedActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $isAdministrator = $user && ((int) $user->id === 1 || $user->roles()->where('name', 'ADMINISTRATEUR')->exists());
        abort_unless($isAdministrator, 403);

        $filters = $request->validate([
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $logs = AdvancedActivityLog::with('user')
            ->when($request->filled('user_id'), fn ($query) => $query->where('user_id', $request->input('user_id')))
            ->when($request->filled('from'), fn ($query) => $query->whereDate('created_at', '>=', $request->input('from')))
            ->when($request->filled('to'), fn ($query) => $query->whereDate('created_at', '<=', $request->input('to')))
            ->latest('created_at')
            ->paginate(30)
            ->withQueryString();

        return view('advanced.activity-logs.index', [
            'logs' => $logs,
            'users' => User::orderBy('name')->get(['id', 'name']),
            'filters' => $filters,
        ]);
    }
}
