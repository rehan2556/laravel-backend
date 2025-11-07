<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ✅ Remove order_item_id from orders table properly
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'order_item_id')) {
                // Drop foreign key first
                $table->dropForeign(['order_item_id']);
                // Now drop column
                $table->dropColumn('order_item_id');
            }
        });

        // ✅ Add order_id to order_items table
        Schema::table('order_items', function (Blueprint $table) {
            if (!Schema::hasColumn('order_items', 'order_id')) {
                $table->unsignedBigInteger('order_id')->nullable()->after('id');
                $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
            }
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            if (Schema::hasColumn('order_items', 'order_id')) {
                $table->dropForeign(['order_id']);
                $table->dropColumn('order_id');
            }
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedBigInteger('order_item_id')->nullable();
            $table->foreign('order_item_id')->references('id')->on('order_items')->onDelete('cascade');
        });
    }
};
