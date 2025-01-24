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
        Schema::create('razredi', function (Blueprint $table) {
            $table->id();
            $table->string('naziv_razreda');
            $table->string('uzrast');
            $table->unsignedBigInteger('voditelj_grupe');

            $table->foreign('voditelj_grupe')->references('id')->on('zaposlenici')->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('razredi');
    }
};
