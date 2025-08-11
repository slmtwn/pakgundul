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
        Schema::create('payment_pbbs', function (Blueprint $table) {
            $table->id();
            $table->string('nop');
            $table->string('thnpajak');
            $table->string('denda');
            $table->string('pembayaran');
            $table->string('tp');
            $table->string('noresi');
            $table->date('tglbayar');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_pbbs');
    }
};
