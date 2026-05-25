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
            ['nazwa'=>'Kalistenika dla początkujących','opis'=>'Trening kalisteniczny dla początkujących to świetny sposób, żeby zbudować siłę, sprawność i
            lepszą kontrolę nad własnym ciałem bez użycia skomplikowanego sprzętu. Opiera się na prostych ruchach takich jak pompki, przysiady, podciągania czy deski, które można stopniowo utrudniać w miarę postępów.',
            'czas'=>'45min','cel'=>'rozbudowa masy mięśniowej i siły',
            'preferencja'=>'kalistenika','equ'=>'drążek do podciągania i pompek na poręczach','poziom'=>'poczatkujacy',
            'zdjęcie'=>'img/kalistenika_v1.jpg', 'przeznaczenie'=>'Trening przeznaczony dla osób początkujących, ceniących sobie prostote oraz niewymagający karnetu na siłownie'
            ],
            ['nazwa'=>'Siłowniany zapał','opis'=>'Trening kondycyjny na siłowni to ukierunkowana praca nad wydolnością, czyli tym, jak długo i intensywnie jesteś w stanie pracować, zanim „odetnie Ci prąd”. Zamiast skupiać się tylko na sile maksymalnej,
            taki trening łączy elementy cardio z ćwiczeniami siłowymi wykonywanymi w wyższej intensywności i z krótszymi przerwami.',
            'czas'=>'30min','cel'=>'poprawa kondycji, wydolności i siły',
            'preferencja'=>'siłownia','equ'=>'skakanka, hantle','poziom'=>'dla każdego',
            'zdjęcie'=>'img/siłownia_cardio_v1.jpg', 'przeznaczenie'=>'Trening przeznaczony dla osób chcących poprawić swoją wydolność, spalić tkanke tłuszczową oraz poprawić siłę'
            ]
        ]
        );
    }
}
