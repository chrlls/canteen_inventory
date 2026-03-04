@extends('layouts.app')
@section('title', $supplier->supplier_name . ' — Canteen Inventory')

@section('content')

{{-- Page Header --}}
<div class="page-header">
    <div>
        <a href="{{ route('suppliers.index') }}" class="back-link">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
            </svg>
            Back to Suppliers
        </a>
        <h1 class="page-title">{{ $supplier->supplier_name }}</h1>
        <p class="page-subtitle"><span class="cell-code">{{ $supplier->supplier_code }}</span></p>
    </div>
    <a href="{{ route('stock_entries.create', ['supplier_id' => $supplier->id]) }}" class="btn btn-primary">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
        Add Stock Entry
    </a>
</div>

{{-- Detail Cards --}}
<div class="detail-grid">
    <div class="detail-card">
        <div class="detail-label">Contact Email</div>
        <div class="detail-value normal">{{ $supplier->contact_email }}</div>
    </div>
    <div class="detail-card">
        <div class="detail-label">Contact Number</div>
        <div class="detail-value normal">{{ $supplier->contact_number }}</div>
    </div>
    <div class="detail-card">
        <div class="detail-label">Total Deliveries</div>
        <div class="detail-value">{{ $supplier->products->count() }}</div>
    </div>
</div>

{{-- Products Supplied Table --}}
<div class="card">
    <div class="card-header">
        <div>
            <div class="card-title">Products Supplied</div>
            <div class="card-subtitle">All delivery records associated with this supplier.</div>
        </div>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>Product</th>
                <th>Code</th>
                <th class="text-right">Quantity</th>
                <th>Delivery Reference</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($supplier->products as $product)
                <tr>
                    <td>
                        <a class="table-link" href="{{ route('products.show', $product) }}">
                            {{ $product->product_name }}
                        </a>
                    </td>
                    <td><span class="cell-code">{{ $product->product_code }}</span></td>
                    <td class="text-right cell-number">{{ $product->pivot->quantity }}</td>
                    <td class="cell-mono">{{ $product->pivot->delivery_reference }}</td>
                    <td class="cell-date">{{ optional($product->pivot->created_at)->format('M d, Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.25v8.25a1.5 1.5 0 01-1.5 1.5H5.25a1.5 1.5 0 01-1.5-1.5v-8.25" />
                            </svg>
                            No deliveries recorded. <a href="{{ route('stock_entries.create', ['supplier_id' => $supplier->id]) }}" class="table-link">Add a stock entry →</a>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection