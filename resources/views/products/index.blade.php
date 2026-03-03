@extends('layouts.app')
@section('title', 'Products — Canteen Inventory')

@section('content')

{{-- Page Header --}}
<div class="page-header">
    <div>
        <h1 class="page-title">Products</h1>
        <p class="page-subtitle">Track all inventory items and their current stock levels.</p>
    </div>
    <a href="{{ route('products.create') }}" class="btn btn-primary">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
        Add Product
    </a>
</div>

{{-- Stats --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.25v8.25a1.5 1.5 0 01-1.5 1.5H5.25a1.5 1.5 0 01-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 109.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1114.625 7.5H12m0 0V21m-8.625-9.75h18c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125h-18c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
            </svg>
        </div>
        <div class="stat-label">Total Products</div>
        <div class="stat-value">{{ $stats['total_products'] }}</div>
    </div>

    <div class="stat-card card-green">
        <div class="stat-icon green">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 006 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0118 16.5h-2.25m-7.5 0h7.5m-7.5 0l-1 3m8.5-3l1 3" />
            </svg>
        </div>
        <div class="stat-label">Total Stock</div>
        <div class="stat-value">{{ $stats['total_stock'] }}</div>
    </div>

    <div class="stat-card card-rose">
        <div class="stat-icon rose">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
            </svg>
        </div>
        <div class="stat-label">Low Stock (≤ 5)</div>
        <div class="stat-value">{{ $stats['low_stock'] }}</div>
    </div>
</div>

{{-- Product Table --}}
<div class="card">
    <div class="card-header">
        <div>
            <div class="card-title">Product List</div>
            <div class="card-subtitle">Click View to see the full delivery history for each product.</div>
        </div>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>Code</th>
                <th>Name</th>
                <th class="text-right">Price</th>
                <th class="text-right">Stock</th>
                <th class="text-center">Status</th>
                <th class="text-center">Action</th>
            </tr>
        </thead>
        <tbody>
        @forelse($products as $product)
            <tr>
                <td><span class="cell-code">{{ $product->product_code }}</span></td>
                <td class="cell-name">{{ $product->product_name }}</td>
                <td class="text-right cell-number">₱{{ number_format($product->price, 2) }}</td>
                <td class="text-right cell-number">{{ $product->current_stock }}</td>
                <td class="text-center">
                    @if($product->current_stock <= 5)
                        <span class="badge badge-low">Low</span>
                    @else
                        <span class="badge badge-ok">OK</span>
                    @endif
                </td>
                <td class="text-center">
                    <a href="{{ route('products.show', $product) }}" class="btn btn-secondary btn-sm" style="cursor:pointer;">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        View
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">
                    <div class="empty-state">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.25v8.25a1.5 1.5 0 01-1.5 1.5H5.25a1.5 1.5 0 01-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 109.375 7.5H12m0-2.625V7.5" />
                        </svg>
                        No products yet. <a href="{{ route('products.create') }}" class="table-link">Add your first product →</a>
                    </div>
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

@endsection