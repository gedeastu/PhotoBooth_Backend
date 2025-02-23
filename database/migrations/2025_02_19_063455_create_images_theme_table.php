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
        Schema::create('images_theme', function (Blueprint $table) {
            $table->uuid('id_images_theme')->primary();
            $table->string('image',255)->nullable();
            $table->boolean('status_images_theme')->default(1);
            $table->uuid('id_theme');
            $table->timestamps();

            $table->foreign('id_theme')->references('id_theme')->on('themes')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('images_theme');
        Schema::table('images_theme', function (Blueprint $table) {
            $table->dropForeign(['id_theme']); 
            $table->dropColumn('id_theme');
        });

    }
};
