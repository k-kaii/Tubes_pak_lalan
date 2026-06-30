<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Jadwal;
use App\Models\MataKuliah;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $jadwals = Jadwal::with(['dosen', 'mataKuliah'])
            ->when($search, function ($q) use ($search) {
                $q->where('hari', 'like', "%{$search}%")
                    ->orWhere('kelas', 'like', "%{$search}%")
                    ->orWhereHas('dosen', fn ($d) => $d->where('nama', 'like', "%{$search}%"))
                    ->orWhereHas('mataKuliah', fn ($m) => $m->where('nama_matakuliah', 'like', "%{$search}%"));
            })
            ->orderBy('hari')
            ->paginate(10)
            ->withQueryString();

        return view('jadwal.index', compact('jadwals', 'search'));
    }

    public function create()
    {
        $dosens = Dosen::orderBy('nama')->get();
        $mataKuliahs = MataKuliah::orderBy('nama_matakuliah')->get();
        return view('jadwal.create', compact('dosens', 'mataKuliahs'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_matakuliah' => ['required', 'exists:mata_kuliahs,kode_matakuliah'],
            'nidn' => ['required', 'exists:dosens,nidn'],
            'kelas' => ['required', 'size:1'],
            'hari' => ['required', 'max:10'],
            'jam' => ['required', 'max:20'],
        ]);

        Jadwal::create($data);
        return redirect()->route('jadwal.index')->with('success', 'Data jadwal berhasil ditambahkan.');
    }

    public function show(Jadwal $jadwal)
    {
        $jadwal->load(['dosen', 'mataKuliah']);
        return view('jadwal.show', compact('jadwal'));
    }

    public function edit(Jadwal $jadwal)
    {
        $dosens = Dosen::orderBy('nama')->get();
        $mataKuliahs = MataKuliah::orderBy('nama_matakuliah')->get();
        return view('jadwal.edit', compact('jadwal', 'dosens', 'mataKuliahs'));
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        $data = $request->validate([
            'kode_matakuliah' => ['required', 'exists:mata_kuliahs,kode_matakuliah'],
            'nidn' => ['required', 'exists:dosens,nidn'],
            'kelas' => ['required', 'size:1'],
            'hari' => ['required', 'max:10'],
            'jam' => ['required', 'max:20'],
        ]);

        $jadwal->update($data);
        return redirect()->route('jadwal.index')->with('success', 'Data jadwal berhasil diperbarui.');
    }

    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();
        return redirect()->route('jadwal.index')->with('success', 'Data jadwal berhasil dihapus.');
    }

    public function lihatJadwal(Request $request)
    {
        $search = $request->get('search');
        $jadwals = Jadwal::with(['dosen', 'mataKuliah'])
            ->when($search, function ($q) use ($search) {
                $q->where('hari', 'like', "%{$search}%")
                    ->orWhere('kelas', 'like', "%{$search}%")
                    ->orWhereHas('mataKuliah', fn ($m) => $m->where('nama_matakuliah', 'like', "%{$search}%"));
            })
            ->orderBy('hari')
            ->paginate(10)
            ->withQueryString();

        return view('jadwal.mahasiswa', compact('jadwals', 'search'));
    }
}
