<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = $request->session()->get('cart', []);

        // Attach live product info (especially stock_amount) to each cart line.
        if (!empty($cart)) {
            $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');
            foreach ($cart as $id => $item) {
                $product = $products->get($id);
                $cart[$id]['stock_amount'] = $product?->stock_amount ?? 0;
                $cart[$id]['image'] = $product?->image;
                $cart[$id]['product_exists'] = (bool) $product;
            }
        }

        return view('cart', compact('cart'));
    }

    public function add(Product $product, Request $request)
    {
        // Hard stop: never let an out-of-stock product enter the cart.
        if ($product->stock_amount <= 0) {
            return redirect()->back()->with('error', 'Bu ürün şu anda stokta bulunmamaktadır.');
        }

        $cart = $request->session()->get('cart', []);
        $currentQty = $cart[$product->id]['quantity'] ?? 0;
        $requestedQty = (int) $request->input('quantity', 1);
        $newQty = $currentQty + $requestedQty;

        // Don't let cart quantity exceed available stock.
        if ($newQty > $product->stock_amount) {
            return redirect()->back()->with('error', 'Stokta yeterli ürün bulunmamaktadır. Kalan stok: ' . $product->stock_amount);
        }

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] = $newQty;
        } else {
            $cart[$product->id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $newQty,
                'slug' => $product->slug,
            ];
        }

        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', '"'.$product->name.'" sepete eklendi!');
    }

    public function remove($id, Request $request)
    {
        $cart = $request->session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            $request->session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Ürün sepetten kaldırıldı!');
    }

    public function updateQuantity(Request $request, Product $product)
    {
        $maxStock = max(1, (int) $product->stock_amount);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:'.$maxStock],
        ], [
            'quantity.max' => 'Stok miktarını aşan miktar girilemez. Maksimum: '.$maxStock,
        ]);

        $cart = $request->session()->get('cart', []);

        if (!isset($cart[$product->id])) {
            return redirect()->route('cart.index')->with('error', 'Ürün sepette bulunamadı.');
        }

        $cart[$product->id]['quantity'] = $validated['quantity'];
        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Miktar güncellendi.');
    }
}
