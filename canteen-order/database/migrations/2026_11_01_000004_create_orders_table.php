<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_no', 20)->unique();
            $table->foreignId('customer_id')->constrained()->restrictOnDelete();
            $table->dateTime('order_date');
            $table->enum('status', ['Pending', 'Preparing', 'Ready',
                'Completed', 'Cancelled'])->default('Pending');
            $table->enum('payment_method', ['Cash', 'UPI', 'Card'])
                ->default('Cash');
            $table->enum('payment_status', ['Unpaid', 'Paid'])
                ->default('Unpaid');
            $table->decimal('total_amount', 10, 2)->default(0);
            $table->string('remarks', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
