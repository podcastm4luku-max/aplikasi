<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PemanfaatanController extends Controller
{
    public function index()
    {
        // Menampilkan view tanpa mengubah logika frontend
        return view('pemanfaatan.lihat');
    }
}
