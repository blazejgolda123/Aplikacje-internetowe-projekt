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
        ['nazwa'=>'Siłka dla każdego', 'czas'=>'30-60min','cel'=>'budowa masy',
        'preferencja'=>'kalistenika','equ'=>'sprzet z silowni','poziom'=>'poczatkujacy',
        'zdjęcie'=>'public/img/kali.jpg']
        ]
        );
    }
}
