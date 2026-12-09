<?php

namespace App\Http\Controllers;

class BilikSuaraController extends Controller
{
    public function index()
    {
        return view('landing.bilik-suara', [
            'jamBuka' => '07.00',
            'jamTutup' => '15.00',
            'sudahMemilih' => false,
            'status' => 'belum',
        ]);
    }
}