@extends('layouts.app')
@section('title','Dashboard')
@section('content')
<div class="hero">
    <div>
        <h2>Dashboard Akademik</h2>
        <p>Kelola data akademik dengan tampilan modern, rapi, dan mudah digunakan.</p>
    </div>
    <div class="logo">S</div>
</div>
<div class="grid">
    <div class="stat"><span>Total Dosen</span><h3>{{ $stats['dosen'] }}</h3></div>
    <div class="stat"><span>Total Mahasiswa</span><h3>{{ $stats['mahasiswa'] }}</h3></div>
    <div class="stat"><span>Mata Kuliah</span><h3>{{ $stats['mata_kuliah'] }}</h3></div>
    <div class="stat"><span>Data KRS</span><h3>{{ $stats['krs'] }}</h3></div>
</div>
<div class="card">
    <h3>Jadwal Perkuliahan Terbaru</h3>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Mata Kuliah</th><th>Dosen</th><th>Kelas</th><th>Hari</th><th>Jam</th></tr></thead>
            <tbody>
            @forelse($jadwals as $jadwal)
                <tr>
                    <td>{{ $jadwal->mataKuliah->nama_matakuliah ?? '-' }}</td>
                    <td>{{ $jadwal->dosen->nama ?? '-' }}</td>
                    <td><span class="badge">{{ $jadwal->kelas }}</span></td>
                    <td>{{ $jadwal->hari }}</td>
                    <td>{{ $jadwal->jam }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="empty">Belum ada jadwal.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="card">
    <h3>KRS Terbaru</h3>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Mahasiswa</th><th>NPM</th><th>Mata Kuliah</th><th>SKS</th></tr></thead>
            <tbody>
            @forelse($krsTerbaru as $item)
                <tr>
                    <td>{{ $item->mahasiswa->nama ?? '-' }}</td>
                    <td>{{ $item->npm }}</td>
                    <td>{{ $item->mataKuliah->nama_matakuliah ?? '-' }}</td>
                    <td>{{ $item->mataKuliah->sks ?? 0 }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="empty">Belum ada data KRS.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
