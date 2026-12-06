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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users', 'id');
            $table->string('location');
            $table->enum('pay_method', ['cash', 'card', 'e_wallet'])->default('cash');
            $table->enum('borrowing_status', ['preparing', 'sent', 'received'])->default('preparing');
            $table->enum('payment_status', ['paid', 'pending'])->default('pending');
            $table->decimal('total_price', 10, 2);
            $table->timestamps();  //created_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
