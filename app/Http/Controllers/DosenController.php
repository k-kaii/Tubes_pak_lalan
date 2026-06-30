<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $dosens = Dosen::query()
            ->when($search, fn ($q) => $q->where('nidn', 'like', "%{$search}%")->orWhere('nama', 'like', "%{$search}%"))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('dosen.index', compact('dosens', 'search'));
    }

    public function create()
    {
        return view('dosen.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nidn' => ['required', 'digits:10', 'unique:dosens,nidn'],
            'nama' => ['required', 'max:50'],
        ]);

        Dosen::create($data);
        return redirect()->route('dosen.index')->with('success', 'Data dosen berhasil ditambahkan.');
    }

    public function show(Dosen $dosen)
    {
        return view('dosen.show', compact('dosen'));
    }

    public function edit(Dosen $dosen)
    {
        return view('dosen.edit', compact('dosen'));
    }

    public function update(Request $request, Dosen $dosen)
    {
        $data = $request->validate([
            'nama' => ['required', 'max:50'],
        ]);

        $dosen->update($data);
        return redirect()->route('dosen.index')->with('success', 'Data dosen berhasil diperbarui.');
    }

    public function destroy(Dosen $dosen)
    {
        try {
            $dosen->delete();
            return redirect()->route('dosen.index')->with('success', 'Data dosen berhasil dihapus.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Data dosen tidak bisa dihapus karena masih dipakai di data mahasiswa atau jadwal.');
        }
    }
}
