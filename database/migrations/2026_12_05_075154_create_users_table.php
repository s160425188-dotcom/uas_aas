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
        Schema::create('users', function (Blueprint $table) {
        $table->id();
        $table->string('name', 100);
        $table->string('email', 150)->unique();
        $table->string('password');                        // hash Bcrypt/Argon2 (Cryptographic Failures)
        $table->enum('role', ['admin', 'pegawai', 'customer'])->default('customer'); // default Customer
        $table->string('phone', 20)->nullable();
        $table->text('address')->nullable();
        $table->string('avatar')->nullable();              // nama file acak (UUID), bukan nama asli
        $table->boolean('is_active')->default(true);
        $table->unsignedTinyInteger('failed_attempts')->default(0);
        $table->timestamp('locked_until')->nullable();     // lockout akun (lapis kedua selain rate limiter)
        $table->timestamp('last_login_at')->nullable();
        $table->rememberToken();
        $table->timestamps();
        $table->softDeletes();

        $table->index('role');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
