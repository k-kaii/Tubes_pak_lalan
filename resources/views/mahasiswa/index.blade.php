@extends('layouts.app')
@section('title','Data Mahasiswa')
@section('content')
<div class="card">
    <div style="display:flex;justify-content:space-between;gap:12px;align-items:center;flex-wrap:wrap">
        <div><h3>Daftar Mahasiswa</h3><p class="muted">Kelola data mahasiswa dan dosen pembimbing.</p></div>
        <a class="btn btn-primary" href="{{ route('mahasiswa.create') }}">+ Tambah Mahasiswa</a>
    </div>
    <form class="searchbar" method="GET"><input name="search" value="{{ $search }}" placeholder="Cari NPM atau nama"><button class="btn btn-secondary">Cari</button></form>
    <div class="table-wrap"><table><thead><tr><th>NPM</th><th>Nama</th><th>Dosen PA</th><th>Aksi</th></tr></thead><tbody>
    @forelse($mahasiswas as $m)
    <tr><td>{{ $m->npm }}</td><td>{{ $m->nama }}</td><td>{{ $m->dosen->nama ?? '-' }}</td><td class="actions"><a class="btn btn-secondary" href="{{ route('mahasiswa.show',$m) }}">Detail</a><a class="btn btn-warning" href="{{ route('mahasiswa.edit',$m) }}">Edit</a><form method="POST" action="{{ route('mahasiswa.destroy',$m) }}" onsubmit="return confirm('Hapus data mahasiswa ini?')">@csrf @method('DELETE')<button class="btn btn-danger">Hapus</button></form></td></tr>
    @empty<tr><td colspan="4" class="empty">Data mahasiswa belum ada.</td></tr>@endforelse
    </tbody></table></div><div class="pagination">{{ $mahasiswas->links() }}</div>
</div>
@endsection
