<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropForeign(['id_theme']); // Drop the foreign key constraint
        });
    }

    public function down()
    {
        Schema::table('events', function (Blueprint $table) {
            $table->foreign('id_theme')->references('id')->on('themes'); // Recreate the foreign key if needed
        });
    }
};
