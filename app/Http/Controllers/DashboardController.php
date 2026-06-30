<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Jadwal;
use App\Models\Kr;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'dosen' => Dosen::count(),
            'mahasiswa' => Mahasiswa::count(),
            'mata_kuliah' => MataKuliah::count(),
            'jadwal' => Jadwal::count(),
            'krs' => Kr::count(),
        ];

        $jadwals = Jadwal::with(['dosen', 'mataKuliah'])->latest()->take(5)->get();
        $krsTerbaru = Kr::with(['mahasiswa', 'mataKuliah'])->latest()->take(5)->get();

        return view('dashboard', compact('stats', 'jadwals', 'krsTerbaru'));
    }
}
