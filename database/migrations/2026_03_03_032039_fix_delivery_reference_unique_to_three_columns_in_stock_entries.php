<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration 
{
    public function up(): void
    {
        Schema::table('stock_entries', function (Blueprint $table) {
            // Must drop FKs before dropping the unique index MySQL uses them on
            $table->dropForeign(['supplier_id']);

            // Drop the 2-column unique index
            $table->dropUnique('stock_entries_supplier_delivery_unique');

            // Re-add the foreign key
            $table->foreign('supplier_id')
                ->references('id')->on('suppliers')
                ->cascadeOnDelete();

            // Correct 3-column unique:
            // same delivery_reference + supplier = OK across different products (one batch)
            // same delivery_reference + supplier + product = duplicate, blocked
            $table->unique(
            ['supplier_id', 'delivery_reference', 'product_id'],
                'stock_entries_supplier_ref_product_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('stock_entries', function (Blueprint $table) {
            $table->dropForeign(['supplier_id']);
            $table->dropUnique('stock_entries_supplier_ref_product_unique');
            $table->foreign('supplier_id')
                ->references('id')->on('suppliers')
                ->cascadeOnDelete();
            $table->unique(
            ['supplier_id', 'delivery_reference'],
                'stock_entries_supplier_delivery_unique'
            );
        });
    }
};
