<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            // Drop foreign key first
            $table->dropForeign(['user_id']);

            // Make column nullable
            $table->unsignedBigInteger('user_id')->nullable()->change();

            // Re-add foreign key
            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->nullOnDelete(); // or ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            // Drop updated FK
            $table->dropForeign(['user_id']);

            // Revert to NOT NULL
            $table->unsignedBigInteger('user_id')->nullable(false)->change();

            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->cascadeOnDelete();
        });
    }
};
