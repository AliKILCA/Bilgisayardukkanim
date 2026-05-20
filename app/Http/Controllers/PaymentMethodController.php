<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod;
use Illuminate\Http\Request;

class PaymentMethodController extends Controller
{
    public function index(Request $request)
    {
        $paymentMethods = $request->user()->paymentMethods()->latest()->get();

        return view('user.payments', compact('paymentMethods'));
    }

    public function create()
    {
        return view('user.payments_create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'card_name' => ['required', 'string', 'max:255'],
            'card_number' => ['required', 'string', 'regex:/^[0-9 ]{13,23}$/'],
            'expiry_date' => ['required', 'string', 'regex:/^(0[1-9]|1[0-2])\/?([0-9]{2})$/'],
        ], [
            'card_number.regex' => 'Geçerli bir kart numarası giriniz.',
            'expiry_date.regex' => 'Son kullanma tarihi MM/YY formatında olmalıdır.',
        ]);

        $request->user()->paymentMethods()->create([
            'card_name' => $validated['card_name'],
            'card_number' => preg_replace('/\s+/', '', $validated['card_number']),
            'expiry_date' => $validated['expiry_date'],
        ]);

        return redirect()->route('user.payments')->with('success', 'Kart başarıyla kaydedildi.');
    }

    public function destroy(Request $request, PaymentMethod $paymentMethod)
    {
        if ($paymentMethod->user_id !== $request->user()->id) {
            abort(403);
        }

        $paymentMethod->delete();

        return redirect()->route('user.payments')->with('success', 'Kart silindi.');
    }
}
