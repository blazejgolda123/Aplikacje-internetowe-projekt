<?php

namespace Database\Seeders;

use App\Models\Pytania;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PytanieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Pytania::insert(
            [
            ['pytanie'=>'Dla kogo jest ten trening?', 'zestaw_id'=>'1','odpowiedz'=>
            'Trening moze wykonywac kazdy bez względu na wiek, jednak jesli uwazasz,
            że nie jesteś w stanie wykonac treningu z roznych powodów skontaktuj sie z nami poprzez formularz.'
            ],
            ['pytanie'=>'Co potrzebuję do treningu?', 'zestaw_id'=>'1','odpowiedz'=>'Do treningu potrzebujesz wody, sprzętu oraz chęci'
            ]
            ]);

    }
}
