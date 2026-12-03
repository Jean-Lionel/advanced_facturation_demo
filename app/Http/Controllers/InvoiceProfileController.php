<?php

namespace App\Http\Controllers;

use App\Models\InvoiceProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvoiceProfileController extends Controller
{
    private function rules($id = null)
    {
        return [
            'name' => 'required|string|max:255', 'trade_name' => 'nullable|string|max:255',
            'tin' => 'nullable|string|max:100', 'rc' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:2000', 'phone' => 'nullable|string|max:100',
            'email' => 'nullable|email|max:255', 'website' => 'nullable|string|max:255',
            'country' => 'required|string|max:100', 'city' => 'nullable|string|max:100',
            'currency' => 'required|string|max:10', 'bank_name' => 'nullable|string|max:255',
            'bank_account' => 'nullable|string|max:255', 'iban' => 'nullable|string|max:100',
            'footer' => 'nullable|string|max:2000', 'is_active' => 'nullable|boolean',
            'logo' => 'nullable|image|max:2048',
        ];
    }

    public function index()
    {
        return view('invoice_profiles.index', ['profiles' => InvoiceProfile::orderByDesc('is_default')->orderBy('name')->get()]);
    }

    public function create() { return view('invoice_profiles.form', ['profile' => new InvoiceProfile()]); }
    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $data['is_active'] = $request->boolean('is_active');
        if ($request->hasFile('logo')) $data['logo'] = $request->file('logo')->store('invoice-profiles', 'public');
        $profile = InvoiceProfile::create($data);
        if (InvoiceProfile::count() === 1 || $request->boolean('is_default')) $this->makeDefault($profile);
        return redirect()->route('invoice-profiles.index')->with('success', 'Profil vendeur enregistré.');
    }
    public function show(InvoiceProfile $invoice_profile)
    {
        return view('invoice_profiles.show', ['profile' => $invoice_profile]);
    }
    public function edit(InvoiceProfile $invoice_profile)
    {
        return view('invoice_profiles.form', ['profile' => $invoice_profile]);
    }
    public function update(Request $request, InvoiceProfile $invoice_profile)
    {
        $data = $request->validate($this->rules($invoice_profile->id));
        $data['is_active'] = $request->boolean('is_active');
        if ($request->hasFile('logo')) $data['logo'] = $request->file('logo')->store('invoice-profiles', 'public');
        $invoice_profile->update($data);
        if ($request->boolean('is_default')) $this->makeDefault($invoice_profile);
        return redirect()->route('invoice-profiles.index')->with('success', 'Profil vendeur mis à jour.');
    }
    public function destroy(InvoiceProfile $invoice_profile)
    {
        if (DB::table('orders')->where('company', 'like', '%"invoice_profile_id":'.$invoice_profile->id.'%')->exists()) {
            return back()->withErrors(['profile' => 'Ce profil figure sur des factures et ne peut pas être supprimé. Désactivez-le à la place.']);
        }
        $invoice_profile->delete();
        return redirect()->route('invoice-profiles.index')->with('success', 'Profil vendeur supprimé.');
    }
    public function setDefault(InvoiceProfile $invoice_profile)
    {
        if (!$invoice_profile->is_active) return back()->withErrors(['profile' => 'Activez le profil avant de le définir par défaut.']);
        $this->makeDefault($invoice_profile);
        return back()->with('success', 'Profil vendeur par défaut mis à jour.');
    }
    private function makeDefault(InvoiceProfile $profile)
    {
        DB::transaction(function () use ($profile) {
            InvoiceProfile::where('is_default', true)->update(['is_default' => false]);
            $profile->update(['is_default' => true, 'is_active' => true]);
        });
    }
}
