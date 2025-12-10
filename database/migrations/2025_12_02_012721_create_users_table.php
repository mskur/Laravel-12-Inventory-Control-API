<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->string('id_user', 20)->primary();
            $table->string('name_user');
            $table->string('email_user')->unique();
            $table->string('password_user');

            // 👇 ini kolom role-nya
            $table->string('role_user', 20)->default('user'); 
            // nilai: 'superadmin' atau 'user' (bisa kamu batasi di validasi)

            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
