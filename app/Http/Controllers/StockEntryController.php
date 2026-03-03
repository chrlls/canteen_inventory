<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockEntry;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StockEntryController extends Controller
{
    public function create()
    {
        return view('stock_entries.create', [
            'products' => Product::orderBy('product_name')->get(),
            'suppliers' => Supplier::orderBy('supplier_name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'delivery_reference' => [
                'required',
                'string',
                'max:255',
                // Same ref + same supplier across DIFFERENT products = ALLOWED (batch delivery)
                // Same ref + same supplier + same product again = BLOCKED (exact duplicate)
                Rule::unique('stock_entries')->where(
        fn($q) => $q->where('supplier_id', $request->supplier_id)
        ->where('product_id', $request->product_id)
            ),
            ],
        ]);

        DB::transaction(function () use ($validated) {
            // 1) Create stock entry (pivot row)
            StockEntry::create($validated);

            // 2) Increase product current_stock automatically
            Product::where('id', $validated['product_id'])
                ->increment('current_stock', $validated['quantity']);
        });

        return redirect()->route('products.show', $validated['product_id'])
            ->with('success', 'Stock entry saved and product stock updated.');
    }
}