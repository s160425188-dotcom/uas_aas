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
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            $table->string('purchase_no', 30)->unique();
            $table->string('supplier_name', 150);
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->date('purchase_date');
            $table->decimal('total', 15, 2)->default(0);
            $table->enum('status', ['draft', 'diterima', 'dibatalkan'])->default('draft'); // stok +, saat 'diterima'
            $table->enum('payment_status', ['pending', 'belum_lunas', 'lunas'])->default('belum_lunas');
            $table->text('note')->nullable();
            $table->timestamps();
        });

        Schema::create('purchase_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('qty');
            $table->decimal('price', 15, 2);
            $table->decimal('subtotal', 15, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchases_tables');
    }
};
