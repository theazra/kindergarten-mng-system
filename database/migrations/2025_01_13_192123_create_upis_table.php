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
        Schema::create('upis', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_polaznika');
            $table->unsignedBigInteger('id_grupe');
            $table->date('datum_polaska');

            $table->foreign('id_polaznika')->references('id')->on('polaznici')->onDelete('cascade');
            $table->foreign('id_grupe')->references('id')->on('courses')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('upis');
    }
};
