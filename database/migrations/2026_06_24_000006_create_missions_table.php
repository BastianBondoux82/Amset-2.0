<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('missions', function (Blueprint $table) {
            $table->bigIncrements('mission_id');
            $table->unsignedBigInteger('entreprise_id');
            $table->unsignedBigInteger('client_id');
            $table->unsignedBigInteger('created_by');
            $table->string('titre');
            $table->text('description')->nullable();
            $table->enum('type', ['reseau', 'dev'])->nullable();
            $table->date('date_debut')->nullable();
            $table->date('date_fin')->nullable();
            $table->enum('statut', ['en_attente', 'en_cours', 'terminee'])->default('en_attente');
            $table->timestamps();

            $table->foreign('entreprise_id')->references('entreprise_id')->on('entreprises')->onDelete('cascade');
            $table->foreign('client_id')->references('client_id')->on('clients')->onDelete('cascade');
            $table->foreign('created_by')->references('user_id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('missions');
    }
};
