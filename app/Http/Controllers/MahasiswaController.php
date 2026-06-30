<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $mahasiswas = Mahasiswa::with('dosen')
            ->when($search, function ($q) use ($search) {
                $q->where('npm', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%");
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('mahasiswa.index', compact('mahasiswas', 'search'));
    }

    public function create()
    {
        $dosens = Dosen::orderBy('nama')->get();
        return view('mahasiswa.create', compact('dosens'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'npm' => ['required', 'digits:10', 'unique:mahasiswas,npm'],
            'nidn' => ['required', 'exists:dosens,nidn'],
            'nama' => ['required', 'max:50'],
            'email' => ['nullable', 'email', 'unique:users,email'],
        ]);

        $userId = null;
        if (! empty($data['email'])) {
            $user = User::create([
                'name' => $data['nama'],
                'email' => $data['email'],
                'password' => Hash::make('password'),
                'role' => 'mahasiswa',
            ]);
            $userId = $user->id;
        }

        Mahasiswa::create([
            'npm' => $data['npm'],
            'nidn' => $data['nidn'],
            'nama' => $data['nama'],
            'user_id' => $userId,
        ]);

        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil ditambahkan. Password akun baru: password.');
    }

    public function show(Mahasiswa $mahasiswa)
    {
        $mahasiswa->load(['dosen', 'krs.mataKuliah']);
        return view('mahasiswa.show', compact('mahasiswa'));
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        $dosens = Dosen::orderBy('nama')->get();
        return view('mahasiswa.edit', compact('mahasiswa', 'dosens'));
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $data = $request->validate([
            'nidn' => ['required', 'exists:dosens,nidn'],
            'nama' => ['required', 'max:50'],
        ]);

        $mahasiswa->update($data);
        if ($mahasiswa->user) {
            $mahasiswa->user->update(['name' => $data['nama']]);
        }

        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        $user = $mahasiswa->user;
        $mahasiswa->delete();
        if ($user) {
            $user->delete();
        }

        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}
