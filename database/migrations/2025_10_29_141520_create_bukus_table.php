<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bukus', function (Blueprint $table) {
            $table->id();                    // primary key bigint unsigned auto-increment
            $table->string('judul_buku');
            $table->year('tahun_terbit');
            $table->string('pengarang');
            $table->integer('harga');
            $table->timestamps();            // created_at dan updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bukus');
    }
};

