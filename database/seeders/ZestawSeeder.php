<?php

namespace Database\Seeders;

use App\Models\Zestaw;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ZestawSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Zestaw::insert(
        [
            ['nazwa'=>'Trening hybrydowy', 'czas'=>'45min','cel'=>'poprawa wydolnosci',
            'preferencja'=>'siłownia/kalistenika','equ'=>'sprzet z silowni','poziom'=>'poczatkujacy',
            'zdjęcie'=>'img/silo.jpg'],
            [
            'nazwa'=>'Zredukuj raz a dobrze', 'czas'=>'60min','cel'=>'redukcja',
            'preferencja'=>'siłownia','equ'=>'sprzet z silowni','poziom'=>'sredniozaawansowany',
            'zdjęcie'=>'img/redukcja.jpg'
            ]
        ]
        );
    }
}
