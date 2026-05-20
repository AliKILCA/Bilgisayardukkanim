<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        $addresses = auth()->check() ? auth()->user()->addresses : collect();
        $paymentMethods = auth()->check() ? auth()->user()->paymentMethods : collect();

        return view('checkout', compact('cart', 'addresses', 'paymentMethods'));
    }

    public function process(Request $request)
    {
        $userId = auth()->id();

        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'address_id' => 'nullable|string',
            'new_address' => 'nullable|string|max:1000',
            // Either pick a saved payment method (must belong to current user) or fill the manual card form.
            'payment_method_id' => [
                'nullable',
                \Illuminate\Validation\Rule::exists('payment_methods', 'id')->where(fn ($q) => $q->where('user_id', $userId)),
            ],
            // Mock credit card fields. Validated for shape only; never persisted.
            'card_name' => 'required_without:payment_method_id|nullable|string|max:255',
            'card_number' => ['required_without:payment_method_id', 'nullable', 'string', 'regex:/^[0-9 ]{13,23}$/'],
            'expiry_date' => ['required_without:payment_method_id', 'nullable', 'string', 'regex:/^(0[1-9]|1[0-2])\/?([0-9]{2})$/'],
            'cvc' => ['required_without:payment_method_id', 'nullable', 'string', 'regex:/^[0-9]{3,4}$/'],
        ], [
            'card_name.required_without' => 'Kart sahibinin adı zorunludur.',
            'card_number.required_without' => 'Kart numarası zorunludur.',
            'card_number.regex' => 'Geçerli bir kart numarası giriniz.',
            'expiry_date.required_without' => 'Son kullanma tarihi zorunludur.',
            'expiry_date.regex' => 'Son kullanma tarihi MM/YY formatında olmalıdır.',
            'cvc.required_without' => 'CVC zorunludur.',
            'cvc.regex' => 'CVC 3 veya 4 haneli olmalıdır.',
            'payment_method_id.exists' => 'Seçilen ödeme yöntemi geçersiz.',
        ]);

        // Resolve final shipping address: either a saved address (validated for ownership) or a freshly typed one.
        $shippingAddress = null;
        if (auth()->check() && !empty($validated['address_id']) && $validated['address_id'] !== 'new') {
            $address = auth()->user()->addresses()->find($validated['address_id']);
            if ($address) {
                $shippingAddress = trim(($address->type ? $address->type.' - ' : '').$address->full_address.($address->city ? ', '.$address->city : '').($address->phone ? ' (Tel: '.$address->phone.')' : ''));
            }
        }

        if (!$shippingAddress) {
            // Fall back to manually typed address.
            $shippingAddress = trim((string) ($validated['new_address'] ?? ''));
        }

        if ($shippingAddress === '') {
            return back()
                ->withInput()
                ->withErrors(['new_address' => 'Lütfen bir teslimat adresi seçin veya yeni bir adres girin.']);
        }

        $cart = $request->session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('success', 'Sepetinizde ürün yok.');
        }

        $totalPrice = 0;
        foreach ($cart as $item) {
            $totalPrice += $item['price'] * $item['quantity'];
        }

        $order = Order::create([
            'user_id' => auth()->id(),
            'customer_name' => $validated['customer_name'],
            'email' => $validated['email'],
            'shipping_address' => $shippingAddress,
            'total_price' => $totalPrice,
            // 'Hazırlanıyor' YERİNE 'pending' YAZIYORUZ:
            'status' => 'pending',
        ]);

        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['id'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['price'],
            ]);
        }

        $request->session()->forget('cart');

        return redirect()->route('checkout.success', $order)->with('success', 'Siparişiniz başarıyla alındı!');
    }

    public function success(\App\Models\Order $order)
    {
        // Only the order owner may view its success page.
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load('items.product');

        return view('checkout.success', compact('order'));
    }
}
