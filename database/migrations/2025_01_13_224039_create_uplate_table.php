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
        Schema::create('uplate', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_polaznika'); // Povezivanje sa tabelom Polaznik
            $table->string('broj_racuna');
            $table->string('iznos'); // Iznos uplate (decimal)
            $table->date('datum_uplate'); // Datum uplate
        
            // Definisanje strane veze
            $table->foreign('id_polaznika')->references('id')->on('polaznici')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('uplate');
    }
};
