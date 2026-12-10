<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Dijalankan saat: php artisan migrate
     */
    public function up(): void
    {
        Schema::create('notifikasi_admin', function (Blueprint $table) {
            $table->id();
            $table->enum('tipe', ['keranjang', 'pesanan_baru', 'pembatalan']);
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->foreignId('poster_id')
                ->nullable()
                ->constrained('poster')
                ->cascadeOnDelete();
            $table->foreignId('pesanan_id')
                ->nullable()
                ->constrained('pesanan')
                ->cascadeOnDelete();
            $table->string('judul', 150);
            $table->text('pesan');
            $table->boolean('dibaca')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Dijalankan saat: php artisan migrate:rollback
     */
    public function down(): void
    {
        Schema::dropIfExists('notifikasi_admin');
    }
};
