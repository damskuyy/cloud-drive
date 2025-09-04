<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
            $table->enum('action', [
                'UPLOAD',
                'DOWNLOAD',
                'DELETE',
                'RENAME',
                'CREATE_FOLDER',
                'DELETE_FOLDER'
            ]); // jenis aksi
            $table->enum('target_type', ['FILE', 'FOLDER']); // target log file/folder
            $table->unsignedBigInteger('target_id'); // id dari file/folder
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
