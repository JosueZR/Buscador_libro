<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reading_lists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('book_key');          // Open Library key, e.g. /works/OL45804W
            $table->string('title');
            $table->string('author')->nullable();
            $table->string('cover_url')->nullable();
            $table->integer('first_publish_year')->nullable();
            $table->enum('status', ['quiero_leer', 'leyendo', 'leido'])->default('quiero_leer');
            $table->timestamps();

            $table->unique(['user_id', 'book_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reading_lists');
    }
};
