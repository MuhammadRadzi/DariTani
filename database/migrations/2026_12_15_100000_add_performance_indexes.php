<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product', function (Blueprint $table) {
            $table->index(['is_available', 'stock_qty'], 'product_available_stock_idx');
            $table->index(['id_category', 'is_available', 'stock_qty'], 'product_category_available_stock_idx');
        });

        Schema::table('order', function (Blueprint $table) {
            $table->index(['id_customer', 'status', 'id_order'], 'order_customer_status_id_idx');
            $table->index(['status', 'id_order'], 'order_status_id_idx');
        });
    }

    public function down(): void
    {
        Schema::table('product', function (Blueprint $table) {
            $table->dropIndex('product_available_stock_idx');
            $table->dropIndex('product_category_available_stock_idx');
        });

        Schema::table('order', function (Blueprint $table) {
            $table->dropIndex('order_customer_status_id_idx');
            $table->dropIndex('order_status_id_idx');
        });
    }
};
