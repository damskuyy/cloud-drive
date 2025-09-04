<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
            $table->foreignId('folder_id')->nullable()->constrained('folders')->onDelete('set null'); 
            $table->string('original_name', 255);   // nama asli file
            $table->string('stored_name', 255);     // nama unik file di server
            $table->string('mime_type', 100);       // tipe file (jpg, png, pdf, dll)
            $table->bigInteger('size');             // ukuran file (bytes)
            $table->string('path', 500);            // lokasi file di server
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('files');
    }
};
