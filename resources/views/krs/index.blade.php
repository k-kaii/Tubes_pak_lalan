@extends('layouts.app')
@section('title','KRS Saya')
@section('content')
<div class="card">
    <h3>Ambil Kartu Rencana Studi</h3>
    <p class="muted">Mahasiswa: <b>{{ $mahasiswa->nama }}</b> | NPM: <b>{{ $mahasiswa->npm }}</b> | Total SKS: <b>{{ $totalSks }}</b></p>
    <form method="POST" action="{{ route('krs.store') }}" class="searchbar">
        @csrf
        <select name="kode_matakuliah" required>
            <option value="">Pilih mata kuliah yang ingin diambil</option>
            @foreach($mataKuliahs as $mk)
                <option value="{{ $mk->kode_matakuliah }}">{{ $mk->kode_matakuliah }} - {{ $mk->nama_matakuliah }} ({{ $mk->sks }} SKS)</option>
            @endforeach
        </select>
        <button class="btn btn-primary">Ambil KRS</button>
        <a class="btn btn-success" href="{{ route('krs.export') }}">Export CSV</a>
    </form>
</div>
<div class="card">
    <h3>Daftar KRS yang Diambil</h3>
    <div class="table-wrap"><table><thead><tr><th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Aksi</th></tr></thead><tbody>
    @forelse($krs as $item)
    <tr><td>{{ $item->kode_matakuliah }}</td><td>{{ $item->mataKuliah->nama_matakuliah ?? '-' }}</td><td><span class="badge">{{ $item->mataKuliah->sks ?? 0 }} SKS</span></td><td><form method="POST" action="{{ route('krs.destroy',$item) }}" onsubmit="return confirm('Drop mata kuliah ini?')">@csrf @method('DELETE')<button class="btn btn-danger">Drop</button></form></td></tr>
    @empty<tr><td colspan="4" class="empty">Belum mengambil KRS.</td></tr>@endforelse
    </tbody></table></div>
</div>
@endsection
