<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('poster', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_poster_id')
                ->constrained('kategori_poster')
                ->cascadeOnDelete();
            $table->string('judul', 150);
            $table->string('desainer', 100);
            $table->text('deskripsi');
            $table->unsignedInteger('harga');
            $table->string('format_file', 100)->default('PNG, PDF & AI (300 DPI)');
            $table->string('ukuran', 60)->default('A3 (297 x 420 mm)');
            $table->unsignedInteger('stok_lisensi')->default(50);
            $table->string('gambar')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('poster');
    }
};
