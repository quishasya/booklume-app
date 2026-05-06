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
        Schema::create('borrowings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained()->onDelete('cascade'); //ketika buku dihapus secara otomatis data peminjaman yang terkait juga akan dihapus

            $table->string('name');
            $table->string('phone');
            $table->integer('duration');
            $table->date('borrow_date');
            $table->date('return_date')->nullable();
            $table->enum('status', ['pending', 'borrowed', 'returned'])->default('pending'); //enum=> hanya boleh diisi dengan salah satu dari nilai yang telah ditentukan (pending, borrowed, returned)
            $table->string('code')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('borrowings');
    }
};
