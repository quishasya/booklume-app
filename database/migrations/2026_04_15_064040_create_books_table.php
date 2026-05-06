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
            $table->foreignId('category_id')->constrained()->onDelete('cascade'); // agar kalo data buku dihapus, data kategori yang terkait juga ikut terhapus

            $table->string('title');
            $table->string('author');
            $table->string('publisher');
            $table->integer('year');
            $table->unsignedBigInteger('stock'); // unsignedBigInteger gak bisa menyimpan data minus (-) jadi stok buku gak bisa negatif

            $table->string('cover')->nullable(); // nullable() artinya kolom ini boleh kosong, jadi kita bisa menyimpan data buku tanpa harus mengisi covernya
            $table->text('description')->nullable();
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
