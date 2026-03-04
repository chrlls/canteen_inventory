@extends('layouts.app')
@section('title', 'Suppliers — Canteen Inventory')

@section('content')

{{-- Page Header --}}
<div class="page-header">
    <div>
        <h1 class="page-title">Suppliers</h1>
        <p class="page-subtitle">Manage supplier profiles and their delivery records.</p>
    </div>
    <a href="{{ route('suppliers.create') }}" class="btn btn-primary">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
        Add Supplier
    </a>
</div>

{{-- Stats --}}
<div class="stats-grid">
    <div class="stat-card card-sky">
        <div class="stat-icon sky">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
            </svg>
        </div>
        <div class="stat-label">Total Suppliers</div>
        <div class="stat-value">{{ $stats['total_suppliers'] }}</div>
    </div>

    <div class="stat-card card-green">
        <div class="stat-icon green">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677" />
            </svg>
        </div>
        <div class="stat-label">Active (With Deliveries)</div>
        <div class="stat-value">{{ $stats['with_deliveries'] }}</div>
    </div>
</div>

{{-- Suppliers Table --}}
<div class="card">
    <div class="card-header">
        <div>
            <div class="card-title">Supplier List</div>
            <div class="card-subtitle">Click View to see all products supplied by each supplier.</div>
        </div>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>Code</th>
                <th>Name</th>
                <th>Email</th>
                <th>Contact</th>
                <th class="text-center">Action</th>
            </tr>
        </thead>
        <tbody>
        @forelse($suppliers as $supplier)
            <tr>
                <td><span class="cell-code">{{ $supplier->supplier_code }}</span></td>
                <td class="cell-name">{{ $supplier->supplier_name }}</td>
                <td class="cell-mono">{{ $supplier->contact_email }}</td>
                <td class="cell-mono">{{ $supplier->contact_number }}</td>
                <td class="text-center">
                    <a href="{{ route('suppliers.show', $supplier) }}" class="btn btn-secondary btn-sm" style="cursor:pointer;">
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
                <td colspan="5">
                    <div class="empty-state">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21" />
                        </svg>
                        No suppliers yet. <a href="{{ route('suppliers.create') }}" class="table-link">Add your first supplier →</a>
                    </div>
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

@endsection