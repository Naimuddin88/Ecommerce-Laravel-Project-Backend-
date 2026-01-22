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
        Schema::create('temp_images', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->timestamps();
        });
    }
    //  {
    //     Schema::table('temp_images', function (Blueprint $table) {
    //         if (!Schema::hasColumn('temp_images', 'name')) {
    //             $table->string('name')->nullable();
    //         }
    //         if (!Schema::hasColumn('temp_images', 'created_at')) {
    //             $table->timestamps();
    //         }
    //     });
    // }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temp_images');
    }
    //  {
    //     Schema::table('temp_images', function (Blueprint $table) {
    //         if (Schema::hasColumn('temp_images', 'name')) {
    //             $table->dropColumn('name');
    //         }
    //         if (Schema::hasColumn('temp_images', 'created_at')) {
    //             $table->dropTimestamps();
    //         }
    //     });
    // }
};
