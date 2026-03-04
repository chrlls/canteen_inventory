<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockEntry;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockEntryController extends Controller
{
    public function create(Request $request)
    {
        return view('stock_entries.create', [
            'products' => Product::orderBy('product_name')->get(),
            'suppliers' => Supplier::orderBy('supplier_name')->get(),
            'preProductId' => $request->query('product_id'),
            'preSupplierId' => $request->query('supplier_id'),
        ]);
    }

    public function store(Request $request)
    {
        // Normalize delivery_reference: strip whitespace and force uppercase
        // (mirrors the live JS transform on the form input)
        $request->merge([
            'delivery_reference' => strtoupper(trim($request->delivery_reference)),
        ]);
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'delivery_reference' => ['required', 'string', 'max:255', 'unique:stock_entries,delivery_reference'],
        ]);

        DB::transaction(function () use ($validated) {
            StockEntry::create($validated);
            Product::where('id', $validated['product_id'])
                ->increment('current_stock', $validated['quantity']);
        });

        return redirect()->route('products.show', $validated['product_id'])
            ->with('success', 'Stock entry saved and product stock updated.');
    }
}