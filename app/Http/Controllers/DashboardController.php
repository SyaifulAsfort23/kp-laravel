<?php

namespace App\Http\Controllers;

// use App\Models\Matakuliah;
// use App\Models\Dosen;
// use App\Models\Ruangan;
// use App\Models\Jam;
// use App\Models\Hari;

class DashboardController extends Controller
{
    public function index()
    {
        // Data yang akan dikirim ke view
        $data = [
            'jumlah_matakuliah' => \App\Models\Matakuliah::count(),
            'jumlah_dosen' => \App\Models\Dosen::count(),
            'jumlah_ruangan' => \App\Models\Ruangan::count(),
            'jumlah_jam' => \App\Models\Jam::count(),
            'jumlah_hari' => \App\Models\Hari::count(),
        ];

        // Tampilkan view dashboard
        return view('dashboard', compact('data'));
    }
}

