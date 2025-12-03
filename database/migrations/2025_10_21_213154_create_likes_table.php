<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::create('likes', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->foreignId('magazine_id')->constrained()->onDelete('cascade');
        $table->timestamps();

        // Supaya 1 user tidak bisa like majalah yang sama berkali-kali
        $table->unique(['user_id', 'magazine_id']);
    });
}

public function down(): void
{
    Schema::dropIfExists('likes');
}
};