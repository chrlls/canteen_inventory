<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::withCount('products')->orderBy('supplier_name')->get();

        $stats = [
            'total_suppliers' => $suppliers->count(),
            'with_deliveries' => $suppliers->where('products_count', '>', 0)->count(),
        ];

        return view('suppliers.index', compact('suppliers', 'stats'));
    }

    public function show(Supplier $supplier)
    {
        $supplier->load('products');

        return view('suppliers.show', compact('supplier'));
    }

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        // Normalize supplier_code: strip whitespace and force uppercase
        $request->merge([
            'supplier_code' => strtoupper(trim($request->input('supplier_code', ''))),
        ]);

        $validated = $request->validate([
            'supplier_code' => ['required', 'string', 'max:255', 'unique:suppliers,supplier_code'],
            'supplier_name' => ['required', 'string', 'max:255'],
            'contact_email' => ['required', 'email', 'max:255', 'unique:suppliers,contact_email'],
            'contact_number' => ['required', 'digits:11'],
        ]);

        $supplier = Supplier::create($validated);

        return redirect()->route('suppliers.show', $supplier)->with('success', 'Supplier created.');
    }
}
