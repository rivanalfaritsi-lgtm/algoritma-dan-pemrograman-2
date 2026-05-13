<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->string('title');                    // Judul tugas
            $table->text('description')->nullable();    // Deskripsi (opsional)
            $table->string('subject');                  // Mata pelajaran
            $table->enum('priority', ['rendah', 'sedang', 'tinggi'])->default('sedang');
            $table->datetime('deadline');               // Tenggat waktu
            $table->boolean('is_completed')->default(false); // Status selesai
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
