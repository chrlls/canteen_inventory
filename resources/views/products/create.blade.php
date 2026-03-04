@extends('layouts.app')
@section('title', 'Add Product — Canteen Inventory')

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
        <h1 class="page-title">Add Product</h1>
        <p class="page-subtitle">Register a new item in the canteen inventory.</p>
    </div>
</div>

{{-- Form centered --}}
<div class="form-page-wrap">
    <div class="form-section">
        <form method="POST" action="{{ route('products.store') }}">
            @csrf

            <div class="form-group">
                <label class="form-label" for="product_code">Product Code</label>
                <input
                    id="product_code"
                    type="text"
                    name="product_code"
                    value="{{ old('product_code') }}"
                    class="form-input"
                    placeholder="e.g., P-001"
                    style="text-transform:uppercase;"
                    oninput="this.value=this.value.toUpperCase().trim()"
                    required
                    autocomplete="off"
                >
                <p class="form-hint">Must be unique across all products.</p>
            </div>

            <div class="form-group">
                <label class="form-label" for="product_name">Product Name</label>
                <input
                    id="product_name"
                    type="text"
                    name="product_name"
                    value="{{ old('product_name') }}"
                    class="form-input"
                    placeholder="e.g., Sprite 500ml"
                    required
                    autocomplete="off"
                >
            </div>

            <div class="form-group">
                <label class="form-label" for="price">Price (₱)</label>
                <input
                    id="price"
                    type="number"
                    step="0.01"
                    min="0"
                    name="price"
                    value="{{ old('price') }}"
                    class="form-input"
                    placeholder="e.g., 25.00"
                    required
                >
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0z" />
                    </svg>
                    Create Product
                </button>
                <a href="{{ route('products.index') }}" class="btn btn-ghost">Cancel</a>
            </div>
        </form>
    </div>
</div>

@endsection