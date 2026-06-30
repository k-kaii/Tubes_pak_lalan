<?php

namespace App\Http\Controllers;

use App\Models\MataKuliah;
use Illuminate\Http\Request;

class MataKuliahController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $mataKuliahs = MataKuliah::query()
            ->when($search, fn ($q) => $q->where('kode_matakuliah', 'like', "%{$search}%")->orWhere('nama_matakuliah', 'like', "%{$search}%"))
            ->orderBy('nama_matakuliah')
            ->paginate(10)
            ->withQueryString();

        return view('mata_kuliah.index', compact('mataKuliahs', 'search'));
    }

    public function create()
    {
        return view('mata_kuliah.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_matakuliah' => ['required', 'size:8', 'unique:mata_kuliahs,kode_matakuliah'],
            'nama_matakuliah' => ['required', 'max:50'],
            'sks' => ['required', 'integer', 'min:1', 'max:6'],
        ]);

        MataKuliah::create($data);
        return redirect()->route('mata-kuliah.index')->with('success', 'Data mata kuliah berhasil ditambahkan.');
    }

    public function show(MataKuliah $mata_kuliah)
    {
        return view('mata_kuliah.show', ['mataKuliah' => $mata_kuliah]);
    }

    public function edit(MataKuliah $mata_kuliah)
    {
        return view('mata_kuliah.edit', ['mataKuliah' => $mata_kuliah]);
    }

    public function update(Request $request, MataKuliah $mata_kuliah)
    {
        $data = $request->validate([
            'nama_matakuliah' => ['required', 'max:50'],
            'sks' => ['required', 'integer', 'min:1', 'max:6'],
        ]);

        $mata_kuliah->update($data);
        return redirect()->route('mata-kuliah.index')->with('success', 'Data mata kuliah berhasil diperbarui.');
    }

    public function destroy(MataKuliah $mata_kuliah)
    {
        try {
            $mata_kuliah->delete();
            return redirect()->route('mata-kuliah.index')->with('success', 'Data mata kuliah berhasil dihapus.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Mata kuliah tidak bisa dihapus karena masih dipakai di jadwal atau KRS.');
        }
    }
}
