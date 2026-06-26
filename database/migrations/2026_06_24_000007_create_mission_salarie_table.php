<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mission_salarie', function (Blueprint $table) {
            $table->unsignedBigInteger('mission_id');
            $table->unsignedBigInteger('salarie_id');
            $table->string('role_mission')->nullable();

            $table->primary(['mission_id', 'salarie_id']);
            $table->foreign('mission_id')->references('mission_id')->on('missions')->onDelete('cascade');
            $table->foreign('salarie_id')->references('salarie_id')->on('salaries')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mission_salarie');
    }
};
