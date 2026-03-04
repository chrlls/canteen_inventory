@extends('layouts.app')
@section('title', 'New Stock Entry — Canteen Inventory')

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
        <h1 class="page-title">New Stock Entry</h1>
        <p class="page-subtitle">Record a supplier delivery — product stock will update automatically.</p>
    </div>
</div>

{{-- Form centered --}}
<div class="form-page-wrap">
    <div class="form-section">
        <form method="POST" action="{{ route('stock_entries.store') }}">
            @csrf

            {{-- Product --}}
            <div class="form-group">
                <label class="form-label" for="product_id">Product</label>
                <select id="product_id" name="product_id" class="form-select" required>
                    <option value="">Select a product…</option>
                    @foreach($products as $product)
                        <option
                            value="{{ $product->id }}"
                            @selected(old('product_id', $preProductId) == $product->id)
                        >
                            {{ $product->product_name }} ({{ $product->product_code }})
                        </option>
                    @endforeach
                </select>
                @if($preProductId)
                    <p class="form-hint">Product pre-selected from your navigation.</p>
                @endif
            </div>

            {{-- Supplier --}}
            <div class="form-group">
                <label class="form-label" for="supplier_id">Supplier</label>
                <select id="supplier_id" name="supplier_id" class="form-select" required>
                    <option value="">Select a supplier…</option>
                    @foreach($suppliers as $supplier)
                        <option
                            value="{{ $supplier->id }}"
                            @selected(old('supplier_id', $preSupplierId) == $supplier->id)
                        >
                            {{ $supplier->supplier_name }} ({{ $supplier->supplier_code }})
                        </option>
                    @endforeach
                </select>
                @if($preSupplierId)
                    <p class="form-hint">Supplier pre-selected from your navigation.</p>
                @endif
            </div>

            <div class="form-grid-2">
                {{-- Quantity --}}
                <div class="form-group">
                    <label class="form-label" for="quantity">Quantity</label>
                    <input
                        id="quantity"
                        type="number"
                        name="quantity"
                        min="1"
                        value="{{ old('quantity') }}"
                        class="form-input"
                        placeholder="e.g., 50"
                        required
                    >
                </div>

                {{-- Delivery Reference --}}
                <div class="form-group">
                    <label class="form-label" for="delivery_reference">Delivery Reference</label>
                    <input
                        id="delivery_reference"
                        type="text"
                        name="delivery_reference"
                        value="{{ old('delivery_reference') }}"
                        class="form-input"
                        placeholder="e.g., DR-2026-001"
                        style="text-transform:uppercase;"
                        oninput="this.value=this.value.toUpperCase().trim()"
                        required
                        autocomplete="off"
                    >
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Save Entry
                </button>
                <a href="{{ route('products.index') }}" class="btn btn-ghost">Cancel</a>
            </div>
        </form>
    </div>
</div>

@endsection