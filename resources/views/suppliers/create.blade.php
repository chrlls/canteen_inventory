@extends('layouts.app')
@section('title', 'Add Supplier — Canteen Inventory')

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
        <h1 class="page-title">Add Supplier</h1>
        <p class="page-subtitle">Register a new supplier profile for delivery tracking.</p>
    </div>
</div>

{{-- Form centered --}}
<div class="form-page-wrap">
    <div class="form-section">
        <form method="POST" action="{{ route('suppliers.store') }}">
            @csrf

            <div class="form-group">
                <label class="form-label" for="supplier_code">Supplier Code</label>
                <input
                    id="supplier_code"
                    type="text"
                    name="supplier_code"
                    value="{{ old('supplier_code') }}"
                    class="form-input"
                    placeholder="e.g., S-001"
                    style="text-transform:uppercase;"
                    oninput="this.value=this.value.toUpperCase().trim()"
                    required
                    autocomplete="off"
                >
                <p class="form-hint">Must be unique across all suppliers.</p>
            </div>

            <div class="form-group">
                <label class="form-label" for="supplier_name">Supplier Name</label>
                <input
                    id="supplier_name"
                    type="text"
                    name="supplier_name"
                    value="{{ old('supplier_name') }}"
                    class="form-input"
                    placeholder="e.g., XYZ Supplies Co."
                    required
                    autocomplete="off"
                >
            </div>

            <div class="form-group">
                <label class="form-label" for="contact_email">Contact Email</label>
                <input
                    id="contact_email"
                    type="email"
                    name="contact_email"
                    value="{{ old('contact_email') }}"
                    class="form-input"
                    placeholder="e.g., info@xyzsupplies.com"
                    required
                    autocomplete="off"
                >
                <p class="form-hint">Must be unique.</p>
            </div>

            <div class="form-group">
                <label class="form-label" for="contact_number">Contact Number</label>
                <input
                    id="contact_number"
                    type="tel"
                    name="contact_number"
                    value="{{ old('contact_number') }}"
                    class="form-input {{ $errors->has('contact_number') ? 'is-invalid' : '' }}"
                    placeholder="e.g., 09123456789"
                    maxlength="11"
                    required
                    autocomplete="off"
                >
                <p class="form-hint">Must be exactly 11 digits (e.g. 09123456789).</p>
                @error('contact_number')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0z" />
                    </svg>
                    Create Supplier
                </button>
                <a href="{{ route('suppliers.index') }}" class="btn btn-ghost">Cancel</a>
            </div>
        </form>
    </div>
</div>

@endsection