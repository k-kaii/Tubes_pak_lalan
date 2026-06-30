@extends('layouts.app')
@section('title','Data KRS Mahasiswa')
@section('content')
<div class="card"><h3>Data KRS Mahasiswa</h3><p class="muted">Admin dapat melihat seluruh mata kuliah yang diambil mahasiswa.</p><form class="searchbar" method="GET"><input name="search" value="{{ $search }}" placeholder="Cari nama/NPM/mata kuliah"><button class="btn btn-secondary">Cari</button></form><div class="table-wrap"><table><thead><tr><th>NPM</th><th>Mahasiswa</th><th>Kode MK</th><th>Mata Kuliah</th><th>SKS</th></tr></thead><tbody>@forelse($krs as $item)<tr><td>{{ $item->npm }}</td><td>{{ $item->mahasiswa->nama ?? '-' }}</td><td>{{ $item->kode_matakuliah }}</td><td>{{ $item->mataKuliah->nama_matakuliah ?? '-' }}</td><td><span class="badge">{{ $item->mataKuliah->sks ?? 0 }} SKS</span></td></tr>@empty<tr><td colspan="5" class="empty">Belum ada data KRS.</td></tr>@endforelse</tbody></table></div><div class="pagination">{{ $krs->links() }}</div></div>
@endsection
