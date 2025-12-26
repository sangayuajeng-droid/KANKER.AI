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
    Schema::create('documents', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Siapa yang upload
        $table->string('title'); // Judul artikel
        $table->text('content')->nullable(); // Isi teks
        $table->string('file_path')->nullable(); // Lokasi file PDF
        $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending'); // Status Approval
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
