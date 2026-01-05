<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration (membuat tabel)
     */
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();                         // Primary key
            $table->string('title');              // Judul task
            $table->text('description')->nullable(); // Deskripsi
            $table->date('deadline')->nullable(); // Deadline
            $table->boolean('is_completed')
                  ->default(false);               // Status selesai
            $table->timestamps();                 // created_at & updated_at
        });
    }

    /**
     * Rollback migration (hapus tabel)
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
