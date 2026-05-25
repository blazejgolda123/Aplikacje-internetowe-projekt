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
        [
        ['nazwa'=>'Podciąganie', 'zestaw_id'=>'1','serie'=>'4','powtórzenia'=>'12','filmik'=>'recources/video/podciaganie.mp4', 'RIR'=>'1-2','uwagi'=>'nie spinaj się, staraj sie miec 2 powtórzenia w zapasie', 'przerwa'=>'30s','porady'=>'Ruch zawsze zaczynaj od spięcia łopatek, łokcie prowadź blisko tułowia, brzuch spięty'],
        ['nazwa'=>'V sits', 'zestaw_id'=>'1','serie'=>'3','powtorzenia'=>'15','filmik'=>'recources/video/vsits.mp4', 'RIR'=>'-','uwagi'=>'staraj się rękami wysoko wyciągać tułów aby dotknąc palców stóp','przerwa'=>'30s', 'porady'=>'Staraj się zaczynać z pozycji hollow (nogi i ręce nad ziemią), wykonuj szybkie ruchy'],
        ['nazwa'=>'Pompki', 'zestaw_id'=>'1','serie'=>'3','powtorzenia'=>'12','filmik'=>'recources/video/pompki.mp4', 'RIR'=>'2','uwagi'=>'pauza przed wyjściem do góry','przerwa'=>'30s', 'porady'=>'Łokcie idą wzdłóż tułowia, pełen zakres ruchu, brzuch spięty']
        ]);
    }
}
