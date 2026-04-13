<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Zestaw;

class ZestawController extends Controller
{
    public function home()
    {
        $zestawy = Zestaw::with('cwiczenia')->get();
        return view('index', compact('zestawy'));
    }
}
