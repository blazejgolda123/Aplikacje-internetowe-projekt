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
        Schema::create('zestawy', function (Blueprint $table) {
            $table->id();
            $table->string("nazwa");
            $table->string("opis");
            $table->string("czas");
            $table->string("cel");
            $table->string("preferencja");
            $table->string("equ");
            $table->string("poziom");
            $table->string("zdjęcie");
            $table->string("przeznaczenie");
            $table->timestamps();
        });
        Schema::create('cwiczenia', function (Blueprint $table) {
            $table->id();
            $table->string("nazwa");
            $table->foreignId('zestaw_id')->constrained('zestawy')->onDelete('cascade');
            $table->integer("serie");
            $table->string("powtórzenia");
            $table->string("filmik");
            $table->string("RIR");
            $table->string("uwagi");
            $table->string("przerwa");
            $table->string("porady");
            $table->timestamps();
        });
        Schema::create('rozgrzewka', function (Blueprint $table) {
            $table->id();
            $table->string("nazwa");
            $table->string("partia");
            $table->foreignId('cwiczenie_id')->constrained('cwiczenia')->onDelete('cascade');
            $table->integer("serie");
            $table->string("powtórzenia");
            $table->string("filmik");
            $table->string("uwagi");
            $table->timestamps();
        });
        Schema::create('pytania', function (Blueprint $table) {
            $table->id();
            $table->string("pytanie");
            $table->foreignId('zestaw_id')->constrained('zestawy')->onDelete('cascade');
            $table->string("odpowiedz");
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
<<<<<<< HEAD
        Schema::dropIfExists('zestawy','cwiczenia','rozgrzewka');
=======
        Schema::dropIfExists('zestawy');
>>>>>>> 2f4ab854165161a950e869186b21bdc0f9c6c7e9
    }
};
