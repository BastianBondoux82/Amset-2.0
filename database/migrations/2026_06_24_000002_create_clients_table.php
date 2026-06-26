<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->bigIncrements('client_id');
            $table->unsignedBigInteger('entreprise_id');
            $table->string('nom');
            $table->string('secteur')->nullable();
            $table->string('adresse')->nullable();
            $table->timestamps();

            $table->foreign('entreprise_id')->references('entreprise_id')->on('entreprises')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
