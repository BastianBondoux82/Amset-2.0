<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salarie_metier', function (Blueprint $table) {
            $table->unsignedBigInteger('salarie_id');
            $table->unsignedBigInteger('metier_id');

            $table->primary(['salarie_id', 'metier_id']);
            $table->foreign('salarie_id')->references('salarie_id')->on('salaries')->onDelete('cascade');
            $table->foreign('metier_id')->references('metier_id')->on('metiers')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salarie_metier');
    }
};
