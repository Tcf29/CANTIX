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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("id_service");
            $table->foreign("id_service")->references("id")->on("services");
            $table->string('name');
            $table->string("surname");
            $table->string('email')->unique();
            $table->longText('password');
            $table->enum("status",["ACTIF","INACTIF"]);
            $table->enum("role",["EMPLOYE","PRESTATAIRE","RH","ADMIN"]);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
