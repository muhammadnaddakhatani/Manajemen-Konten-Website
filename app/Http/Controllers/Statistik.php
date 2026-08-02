<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PekerjaModel;
use App\Models\ProyekModel;

class Statistik extends Controller
{
    public function index()
    {
        // Hitung jumlah total pekerja
        $totalPekerja = PekerjaModel::count();

        // Hitung jumlah total proyek
        $totalProyek = ProyekModel::count();

        $proyekSelesai = ProyekModel::where('status', 'Selesai')->count();


        // Kirim data ke view
        return view('home', compact('totalPekerja', 'totalProyek', 'proyekSelesai'));
    }
}
