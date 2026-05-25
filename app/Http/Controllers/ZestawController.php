<?php

namespace App\Http\Controllers;

use App\Models\Cwiczenie;
use App\Models\Pytania;
use Illuminate\Http\Request;
use App\Models\Zestaw;

class ZestawController extends Controller
{
    public function home()
    {
        $zestawy = Zestaw::with('cwiczenia')->get();
        return view('index', compact('zestawy'));
    }
    public function show($id)
    {
        $pytania= Zestaw::with('pytania')->findOrFail($id);
        $zestaw = Zestaw::findOrFail($id);
        return view('szczegoly', compact('zestaw','pytania'));
    }
}
