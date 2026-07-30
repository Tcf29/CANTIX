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
        Schema::create('commandes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("id_employe");
            $table->foreign("id_employe")->references("id")->on("users");
            $table->unsignedBigInteger("id_repas_jour");
            $table->foreign("id_repas_jour")->references("id")->on("repas_jours");
            $table->integer("quantity");
            $table->enum("status_commande",["VALIDER","ANNULER"]);
            $table->string("ordre_commande_jour");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commandes');
    }
};
