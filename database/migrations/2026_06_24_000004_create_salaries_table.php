<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salaries', function (Blueprint $table) {
            $table->bigIncrements('salarie_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('entreprise_id');
            $table->string('telephone', 20)->nullable();
            $table->string('adresse')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
            $table->foreign('entreprise_id')->references('entreprise_id')->on('entreprises')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salaries');
    }
};
