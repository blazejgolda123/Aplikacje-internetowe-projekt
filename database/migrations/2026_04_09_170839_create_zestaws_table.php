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
            $table->string("czas");
            $table->string("cel");
            $table->string("preferencja");
            $table->string("equ");
            $table->string("poziom");
            $table->string("zdjęcie");
            $table->timestamps();
        });
        Schema::create('cwiczenia', function (Blueprint $table) {
            $table->id();
            $table->string("nazwa");
            $table->foreignId('zestaw_id')->constrained('zestawy')->onDelete('cascade');
            $table->integer("serie");
            $table->string("powtórzenia");
            $table->string("filmik");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('zestawy');
    }
};
