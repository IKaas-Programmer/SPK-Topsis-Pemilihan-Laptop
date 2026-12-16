<?php

namespace App\Http\Controllers;

use App\Services\TopsisService;

class TopsisController extends Controller
{
    public function index(TopsisService $topsis)
    {
        $hasil = $topsis->hitung();

        return view('perhitungan.index', compact('hasil'));
    }
}
