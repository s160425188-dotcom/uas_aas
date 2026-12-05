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
       Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_no', 30)->unique();
            $table->foreignId('customer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete(); // pegawai/customer pembuat
            $table->date('sale_date');
            $table->decimal('total', 15, 2)->default(0);
            $table->enum('status', ['draft', 'diproses', 'selesai', 'dibatalkan'])->default('diproses');
            $table->enum('payment_status', ['pending', 'belum_lunas', 'lunas'])->default('belum_lunas');
            $table->text('note')->nullable();
            $table->timestamps();

            $table->index(['sale_date', 'status']);
            $table->index('customer_id');
        });

        Schema::create('sale_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('qty');
            $table->decimal('price', 15, 2);        // snapshot harga saat transaksi (anti manipulasi harga dari client)
            $table->decimal('subtotal', 15, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales_tables');
    }
};
