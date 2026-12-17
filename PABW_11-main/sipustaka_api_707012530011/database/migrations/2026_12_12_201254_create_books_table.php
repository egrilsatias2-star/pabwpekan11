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
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 200);
            $table->string('penulis', 200);
            $table->string('penerbit', 200);
            $table->unsignedSmallInteger('tahun_terbit');
            $table->unsignedInteger('stok');
            $table->string('cover_path')->nullable();
            $table->string('cover_name')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
