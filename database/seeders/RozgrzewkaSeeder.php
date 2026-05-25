<?php

namespace Database\Seeders;

use App\Models\Rozgrzewka;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RozgrzewkaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
      Rozgrzewka::insert(
        [
            ['nazwa'=>'Otwieranie klatki piersiowej w klęku','partia'=>'klatka piersiowa- główna praca, plecy- drugorzędna praca','cwiczenie_id'=>'1','serie'=>'3','powtórzenia'=>'10','filmik'=>'','uwagi'=>'']
        ]);
    }
}
