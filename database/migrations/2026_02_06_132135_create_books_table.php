<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
{
    Schema::create('books', function (Blueprint $table) {

        $table->id();
        $table->unsignedBigInteger('category_id');
        $table->string('title');
        $table->string('author');
        $table->string('isbn')->unique();
        $table->string('publisher')->nullable();
        $table->year('publication_year');
        $table->integer('stock');
        $table->string('cover_image')->nullable();
        $table->text('description')->nullable();
        $table->timestamps();
        $table->foreign('category_id')->references('id')->on('categories');
    });
}

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};