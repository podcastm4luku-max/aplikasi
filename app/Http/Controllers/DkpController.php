<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DkpController extends Controller
{
   public function index()
    {
        // Menampilkan halaman statis sesuai request
        return view('tarif.lia');
    }
}
