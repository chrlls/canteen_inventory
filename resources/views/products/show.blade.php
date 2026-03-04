@extends('layouts.app')
@section('title', $product->product_name . ' — Canteen Inventory')

@section('content')

{{-- Page Header --}}
<div class="page-header">
    <div>
        <a href="{{ route('products.index') }}" class="back-link">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
            </svg>
            Back to Products
        </a>
        <h1 class="page-title">{{ $product->product_name }}</h1>
        <p class="page-subtitle"><span class="cell-code">{{ $product->product_code }}</span></p>
    </div>
    <a href="{{ route('stock_entries.create', ['product_id' => $product->id]) }}" class="btn btn-primary">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
        Add Stock Entry
    </a>
</div>

{{-- Detail Cards --}}
<div class="detail-grid">
    <div class="detail-card">
        <div class="detail-label">Price</div>
        <div class="detail-value">₱{{ number_format($product->price, 2) }}</div>
    </div>
    <div class="detail-card">
        <div class="detail-label">Current Stock</div>
        <div class="detail-value" style="{{ $product->current_stock <= 5 ? 'color:#b91c1c;' : 'color:#15803d;' }}">
            {{ $product->current_stock }}
        </div>
    </div>
    <div class="detail-card">
        <div class="detail-label">Total Delivered</div>
        <div class="detail-value">{{ $totalStockHistory }}</div>
    </div>
</div>

{{-- Stock Entry Table --}}
<div class="card">
    <div class="card-header">
        <div>
            <div class="card-title">Stock Entries</div>
            <div class="card-subtitle">Full delivery history for this product.</div>
        </div>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>Supplier</th>
                <th>Code</th>
                <th>Quantity</th>
                <th>Delivery Reference</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($product->suppliers as $supplier)
                <tr>
                    <td>
                        <a class="table-link" href="{{ route('suppliers.show', $supplier) }}">
                            {{ $supplier->supplier_name }}
                        </a>
                    </td>
                    <td><span class="cell-code">{{ $supplier->supplier_code }}</span></td>
                    <td class="cell-number">{{ $supplier->pivot->quantity }}</td>
                    <td class="cell-mono">{{ $supplier->pivot->delivery_reference }}</td>
                    <td class="cell-date">{{ optional($supplier->pivot->created_at)->format('M d, Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25" />
                            </svg>
                            No stock entries yet. <a href="{{ route('stock_entries.create', ['product_id' => $product->id]) }}" class="table-link">Add one now →</a>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection