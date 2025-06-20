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
        Schema::create('payments', function (Blueprint $table) {
            $table->uuid('id_payment')->primary();
            $table->string('order_id')->unique();
            $table->string('payment_type');
            $table->string('bank')->nullable(); 
            $table->string('va_number')->nullable();
            $table->string('status');
            $table->bigInteger('amount');
            $table->string('transaction_type')->nullable();
            $table->timestamp('pay_at')->nullable();
            $table->boolean('status_payment')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
