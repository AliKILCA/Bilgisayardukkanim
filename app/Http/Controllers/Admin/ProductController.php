<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:products,slug',
            'description' => 'required|string|max:2000',
            'price' => 'required|numeric|min:0',
            'stock_amount' => 'required|integer|min:0',
            'category' => 'required|string|max:255',
            'condition' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $uploadedImages = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $uploadedImages[] = $file->store('products', 'public');
            }
        }
        $validated['images'] = $uploadedImages;

        Product::create($validated);

        return redirect()->route('admin.products.index')->with('success', 'Ürün başarıyla kaydedildi.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:products,slug,' . $product->id,
            'description' => 'required|string|max:2000',
            'price' => 'required|numeric|min:0',
            'stock_amount' => 'required|integer|min:0',
            'category' => 'required|string|max:255',
            'condition' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('products', 'public');
        } elseif ($request->has('remove_image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            // Set the image to null in the validated array so it overwrites the DB column
            $validated['image'] = null;
        }

        // Gallery: process selective deletions first, then append new uploads.
        $currentImages = is_array($product->images) ? $product->images : [];
        $galleryChanged = false;

        if ($request->has('remove_images') && is_array($request->remove_images)) {
            foreach ($request->remove_images as $imgToRemove) {
                if (Storage::disk('public')->exists($imgToRemove)) {
                    Storage::disk('public')->delete($imgToRemove);
                }
                $currentImages = array_filter($currentImages, fn ($img) => $img !== $imgToRemove);
            }
            $currentImages = array_values($currentImages);
            $galleryChanged = true;
        }

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $currentImages[] = $file->store('products', 'public');
            }
            $galleryChanged = true;
        }

        if ($galleryChanged) {
            $validated['images'] = array_values($currentImages);
        } else {
            // Don't overwrite existing images when nothing about the gallery changed.
            unset($validated['images']);
        }

        $product->update($validated);

        return redirect()->route('admin.products.index')->with('success', 'Ürün başarıyla güncellendi.');
    }

    // İŞTE BEKLENEN İMHA METODU
    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        if (is_array($product->images)) {
            foreach ($product->images as $path) {
                Storage::disk('public')->delete($path);
            }
        }
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Ürün sistemden başarıyla silindi.');
    }
}
