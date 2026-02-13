<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
{
    Schema::create('members', function (Blueprint $table) {
        $table->id();
        $table->string('member_code')->unique(); // Untuk kode otomatis nanti
        $table->string('name');
        $table->string('email')->unique();
        $table->string('phone');
        $table->text('address');
        $table->date('join_date');
        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};