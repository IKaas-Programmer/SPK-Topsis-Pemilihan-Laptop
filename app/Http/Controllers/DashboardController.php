<?php

namespace App\Http\Controllers;

use App\Services\TopsisService;

class DashboardController extends Controller
{
    public function index(TopsisService $topsis)
    {
        $hasil = $topsis->hitung();

        return view('dashboard', compact('hasil'));
    }
}
