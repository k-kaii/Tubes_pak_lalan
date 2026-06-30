@extends('layouts.app')
@section('title','Jadwal Perkuliahan')
@section('content')
<div class="card">
    <div style="display:flex;justify-content:space-between;gap:12px;align-items:center;flex-wrap:wrap"><div><h3>Daftar Jadwal</h3><p class="muted">Kelola jadwal kuliah, dosen, hari, jam, dan kelas.</p></div><a class="btn btn-primary" href="{{ route('jadwal.create') }}">+ Tambah Jadwal</a></div>
    <form class="searchbar" method="GET"><input name="search" value="{{ $search }}" placeholder="Cari hari, kelas, dosen, mata kuliah"><button class="btn btn-secondary">Cari</button></form>
    <div class="table-wrap"><table><thead><tr><th>Mata Kuliah</th><th>Dosen</th><th>Kelas</th><th>Hari</th><th>Jam</th><th>Aksi</th></tr></thead><tbody>
    @forelse($jadwals as $jadwal)
    <tr><td>{{ $jadwal->mataKuliah->nama_matakuliah ?? '-' }}</td><td>{{ $jadwal->dosen->nama ?? '-' }}</td><td><span class="badge">{{ $jadwal->kelas }}</span></td><td>{{ $jadwal->hari }}</td><td>{{ $jadwal->jam }}</td><td class="actions"><a class="btn btn-secondary" href="{{ route('jadwal.show',$jadwal) }}">Detail</a><a class="btn btn-warning" href="{{ route('jadwal.edit',$jadwal) }}">Edit</a><form method="POST" action="{{ route('jadwal.destroy',$jadwal) }}" onsubmit="return confirm('Hapus jadwal ini?')">@csrf @method('DELETE')<button class="btn btn-danger">Hapus</button></form></td></tr>
    @empty<tr><td colspan="6" class="empty">Data jadwal belum ada.</td></tr>@endforelse
    </tbody></table></div><div class="pagination">{{ $jadwals->links() }}</div>
</div>
@endsection
