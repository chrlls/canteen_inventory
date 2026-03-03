<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration 
{
    public function up(): void
    {
        Schema::table('stock_entries', function (Blueprint $table) {
            // Drop the old global unique index on delivery_reference alone
            $table->dropUnique('stock_entries_delivery_reference_unique');

            // Add composite unique: same delivery_reference is only blocked
            // when the same supplier tries to reuse it (per-batch uniqueness)
            $table->unique(['supplier_id', 'delivery_reference'], 'stock_entries_supplier_delivery_unique');
        });
    }

    public function down(): void
    {
        Schema::table('stock_entries', function (Blueprint $table) {
            $table->dropUnique('stock_entries_supplier_delivery_unique');
            $table->unique('delivery_reference');
        });
    }
};
