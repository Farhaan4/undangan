<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pelanggans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pemesan');
            $table->string('email');
            $table->string('no_tlpn');

            // relasi ke template (yang punya struktur form)
            $table->foreignId('template_id')->constrained('templates')->cascadeOnDelete();

            // hasil isi form pelanggan, disimpan sebagai JSON
            $table->json('form')->nullable();

            $table->decimal('harga', 15, 2)->nullable();
            $table->enum('status', ['menunggu', 'diterima', 'ditolak'])->default('menunggu');
            $table->string('kode_pelanggan')->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pelanggans');
    }
};
