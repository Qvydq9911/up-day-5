<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('login')->unique(); // Уникальный логин (требование задания)
            $table->string('password');        // Пароль
            $table->string('fio');             // ФИО
            $table->string('phone');           // Контактный телефон
            $table->string('email')->unique(); // E-mail
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
