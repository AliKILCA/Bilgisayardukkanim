<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        $query->when($request->filled('category'), function ($q) use ($request) {
            $category = $request->category;
            $upper = mb_strtoupper($category, 'UTF-8');
            if ($upper === 'DONANIM') {
                $q->whereIn('category', ['CPU', 'GPU', 'RAM']);
            } elseif ($upper !== 'TÜMÜ') {
                $q->where('category', $category);
            }
        })
        ->when($request->filled('min_price'), function ($q) use ($request) {
            $q->where('price', '>=', $request->min_price);
        })
        ->when($request->filled('max_price'), function ($q) use ($request) {
            $q->where('price', '<=', $request->max_price);
        })
        ->when($request->filled('brand'), function ($q) use ($request) {
            $q->where('name', 'LIKE', '%' . $request->brand . '%');
        })
        ->when($request->filled('condition'), function ($q) use ($request) {
            $q->where('condition', $request->condition);
        })
        ->when($request->filled('search'), function ($q) use ($request) {
            $term = '%'.$request->search.'%';
            $q->where(function ($subQ) use ($term) {
                $subQ->where('name', 'LIKE', $term)
                    ->orWhere('description', 'LIKE', $term)
                    ->orWhere('category', 'LIKE', $term);
            });
        });

        $products = $query->paginate(10)->withQueryString();
        $allBrands = $this->buildAllBrands();

        return view('welcome', compact('products', 'allBrands'));
    }

    public function category(Request $request, $category)
    {
        $query = Product::query();

        $upperCat = mb_strtoupper($category, 'UTF-8');
        $query->when($upperCat === 'DONANIM', function ($q) {
            $q->whereIn('category', ['CPU', 'GPU', 'RAM']);
        })
        ->when($upperCat !== 'TÜMÜ' && $upperCat !== 'DONANIM', function ($q) use ($category) {
            $q->where('category', $category);
        })
        ->when($request->filled('min_price'), function ($q) use ($request) {
            $q->where('price', '>=', $request->min_price);
        })
        ->when($request->filled('max_price'), function ($q) use ($request) {
            $q->where('price', '<=', $request->max_price);
        })
        ->when($request->filled('brand'), function ($q) use ($request) {
            $q->where('name', 'LIKE', '%' . $request->brand . '%');
        })
        ->when($request->filled('condition'), function ($q) use ($request) {
            $q->where('condition', $request->condition);
        })
        ->when($request->filled('search'), function ($q) use ($request) {
            $term = '%'.$request->search.'%';
            $q->where(function ($subQ) use ($term) {
                $subQ->where('name', 'LIKE', $term)
                    ->orWhere('description', 'LIKE', $term)
                    ->orWhere('category', 'LIKE', $term);
            });
        });

        $products = $query->paginate(10)->withQueryString();
        $allBrands = $this->buildAllBrands();

        return view('products.category', compact('products', 'category', 'allBrands'));
    }

    /**
     * Build a deduplicated, sorted brand list from DB + predefined fallbacks.
     */
    protected function buildAllBrands()
    {
        $dbBrands = [];
        if (\Illuminate\Support\Facades\Schema::hasColumn('products', 'brand')) {
            $dbBrands = Product::whereNotNull('brand')->distinct()->pluck('brand')->toArray();
        }
        $predefinedBrands = ['ASUS', 'MSI', 'Gigabyte', 'Corsair', 'Apple', 'Intel', 'AMD', 'NVIDIA', 'Logitech', 'Samsung', 'Kingston'];
        return collect(array_merge($dbBrands, $predefinedBrands))
            ->filter(fn ($b) => filled($b))
            ->unique()
            ->sort()
            ->values();
    }

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }
}
