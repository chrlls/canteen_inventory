<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('product_name')->get();

        $stats = [
            'total_products' => $products->count(),
            'total_stock' => $products->sum('current_stock'),
            'low_stock' => $products->where('current_stock', '<=', 5)->count(),
        ];

        return view('products.index', compact('products', 'stats'));
    }

    public function show(Product $product)
    {
        $product->load('suppliers');

        $totalStockHistory = $product->suppliers->sum(fn($s) => $s->pivot->quantity);

        return view('products.show', compact('product', 'totalStockHistory'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        // Normalize product_code: strip whitespace and force uppercase
        $request->merge([
            'product_code' => strtoupper(trim($request->input('product_code', ''))),
        ]);

        $validated = $request->validate([
            'product_code' => ['required', 'string', 'max:255', 'unique:products,product_code'],
            'product_name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
        ]);

        $validated['current_stock'] = 0;

        $product = Product::create($validated);

        return redirect()->route('products.show', $product)->with('success', 'Product created.');
    }
}