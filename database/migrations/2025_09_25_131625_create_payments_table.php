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
            $table->id();
            $table->string('cpf', 14);
            $table->string('description');
            $table->decimal('amount', 10, 2);
            $table->enum('paymentMethod', ['PIX', 'CREDIT_CARD']);
            $table->enum('status', ['PENDING', 'PAID', 'FAIL'])->default('PENDING');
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
