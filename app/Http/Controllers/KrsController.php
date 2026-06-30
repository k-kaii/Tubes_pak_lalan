<?php

namespace App\Http\Controllers;

use App\Models\Kr;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class KrsController extends Controller
{
    private function mahasiswaAktif(): Mahasiswa
    {
        $mahasiswa = Mahasiswa::where('user_id', auth()->id())->first();

        if (! $mahasiswa) {
            $mahasiswa = Mahasiswa::firstOrFail();
        }

        return $mahasiswa;
    }

    public function index()
    {
        $mahasiswa = $this->mahasiswaAktif();
        $krs = Kr::with('mataKuliah')->where('npm', $mahasiswa->npm)->latest()->get();
        $kodeDiambil = $krs->pluck('kode_matakuliah')->toArray();
        $mataKuliahs = MataKuliah::whereNotIn('kode_matakuliah', $kodeDiambil)
            ->orderBy('nama_matakuliah')
            ->get();
        $totalSks = $krs->sum(fn ($item) => $item->mataKuliah->sks ?? 0);

        return view('krs.index', compact('mahasiswa', 'krs', 'mataKuliahs', 'totalSks'));
    }

    public function store(Request $request)
    {
        $mahasiswa = $this->mahasiswaAktif();

        $data = $request->validate([
            'kode_matakuliah' => ['required', 'exists:mata_kuliahs,kode_matakuliah'],
        ]);

        Kr::firstOrCreate([
            'npm' => $mahasiswa->npm,
            'kode_matakuliah' => $data['kode_matakuliah'],
        ]);

        return redirect()->route('krs.index')->with('success', 'Mata kuliah berhasil diambil.');
    }

    public function destroy(Kr $kr)
    {
        $mahasiswa = $this->mahasiswaAktif();

        if ($kr->npm !== $mahasiswa->npm) {
            abort(403);
        }

        $kr->delete();
        return redirect()->route('krs.index')->with('success', 'Mata kuliah berhasil dihapus dari KRS.');
    }

    public function indexAdmin(Request $request)
    {
        $search = $request->get('search');
        $krs = Kr::with(['mahasiswa', 'mataKuliah'])
            ->when($search, function ($q) use ($search) {
                $q->whereHas('mahasiswa', fn ($m) => $m->where('nama', 'like', "%{$search}%")->orWhere('npm', 'like', "%{$search}%"))
                    ->orWhereHas('mataKuliah', fn ($mk) => $mk->where('nama_matakuliah', 'like', "%{$search}%"));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('krs.admin', compact('krs', 'search'));
    }

    public function export(): StreamedResponse
    {
        $mahasiswa = $this->mahasiswaAktif();
        $krs = Kr::with('mataKuliah')->where('npm', $mahasiswa->npm)->get();

        return response()->streamDownload(function () use ($mahasiswa, $krs) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['NPM', 'Nama Mahasiswa', 'Kode MK', 'Mata Kuliah', 'SKS']);
            foreach ($krs as $item) {
                fputcsv($handle, [
                    $mahasiswa->npm,
                    $mahasiswa->nama,
                    $item->kode_matakuliah,
                    $item->mataKuliah->nama_matakuliah ?? '-',
                    $item->mataKuliah->sks ?? 0,
                ]);
            }
            fclose($handle);
        }, 'krs-'.$mahasiswa->npm.'.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }
}
