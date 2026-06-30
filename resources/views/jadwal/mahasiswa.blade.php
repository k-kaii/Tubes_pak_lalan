@extends('layouts.app')
@section('title','Jadwal Kuliah')
@section('content')
<div class="card"><h3>Jadwal Kuliah</h3><p class="muted">Mahasiswa dapat melihat seluruh jadwal perkuliahan.</p><form class="searchbar" method="GET"><input name="search" value="{{ $search }}" placeholder="Cari jadwal"><button class="btn btn-secondary">Cari</button></form><div class="table-wrap"><table><thead><tr><th>Mata Kuliah</th><th>Dosen</th><th>Kelas</th><th>Hari</th><th>Jam</th></tr></thead><tbody>@forelse($jadwals as $jadwal)<tr><td>{{ $jadwal->mataKuliah->nama_matakuliah ?? '-' }}</td><td>{{ $jadwal->dosen->nama ?? '-' }}</td><td><span class="badge">{{ $jadwal->kelas }}</span></td><td>{{ $jadwal->hari }}</td><td>{{ $jadwal->jam }}</td></tr>@empty<tr><td colspan="5" class="empty">Belum ada jadwal.</td></tr>@endforelse</tbody></table></div><div class="pagination">{{ $jadwals->links() }}</div></div>
@endsection
