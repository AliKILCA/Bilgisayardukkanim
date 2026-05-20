<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function index()
    {
        $addresses = auth()->user()->addresses;
        return view('user.addresses', compact('addresses'));
    }

    public function create()
    {
        return view('user.address_form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string|max:255',
            'full_address' => 'required|string|max:1000',
            'city' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
        ]);

        auth()->user()->addresses()->create($validated);

        return redirect()->route('user.addresses.index');
    }

    public function edit(Address $adreslerim)
    {
        abort_if($adreslerim->user_id !== auth()->id(), 403);

        $address = $adreslerim;
        return view('user.address_edit', compact('address'));
    }

    public function update(Request $request, Address $adreslerim)
    {
        abort_if($adreslerim->user_id !== auth()->id(), 403);

        $validated = $request->validate([
            'type' => 'required|string|max:255',
            'full_address' => 'required|string|max:1000',
            'city' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
        ]);

        $adreslerim->update($validated);

        return redirect()
            ->route('user.addresses.index')
            ->with('success', 'Adres başarıyla güncellendi.');
    }

    public function destroy(Address $adreslerim)
    {
        abort_if($adreslerim->user_id !== auth()->id(), 403);

        $adreslerim->delete();
        return redirect()->route('user.addresses.index');
    }
}
