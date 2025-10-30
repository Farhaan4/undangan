<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('templates', function (Blueprint $table) {
            $table->id();
            $table->string('nama_template')->unique();
            $table->string('slug')->unique();
            $table->decimal('harga', 10, 2)->default(0);
            $table->string('foto')->nullable();
            $table->enum('paket', ['starter', 'basic', 'premium'])->default('starter');
            $table->json('form')->nullable();
            $table->foreignId('kategori_id')->constrained('kategoris')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('templates');
    }
};
