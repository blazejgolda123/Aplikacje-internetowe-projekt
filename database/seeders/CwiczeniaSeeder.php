<?php

namespace Database\Seeders;

use App\Models\Cwiczenie;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CwiczeniaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Cwiczenie::insert(
        [['nazwa'=>'Pompki', 'zestaw_id'=>'1','serie'=>'4','powtórzenia'=>'12','filmik'=>'recources/video/pompki.mp4']]);
    }
}
