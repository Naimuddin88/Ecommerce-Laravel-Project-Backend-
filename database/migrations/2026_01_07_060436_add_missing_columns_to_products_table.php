<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
         Schema::table('products', function (Blueprint $table) {

            if (!Schema::hasColumn('products', 'compare_price')) {
                $table->decimal('compare_price', 10, 2)->nullable();
            }

            if (!Schema::hasColumn('products', 'category_id')) {
                $table->unsignedBigInteger('category_id')->nullable();
            }

            if (!Schema::hasColumn('products', 'brand_id')) {
                $table->unsignedBigInteger('brand_id')->nullable();
            }

            if (!Schema::hasColumn('products', 'qty')) {
                $table->integer('qty')->default(0);
            }

            if (!Schema::hasColumn('products', 'short_description')) {
                $table->text('short_description')->nullable();
            }

            if (!Schema::hasColumn('products', 'is_featured')) {
                $table->tinyInteger('is_featured')->default(0);
            }

            if (!Schema::hasColumn('products', 'barcode')) {
                $table->string('barcode')->nullable();
            }

            if (!Schema::hasColumn('products', 'image')) {
                $table->string('image')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            //
        });
    }
};
