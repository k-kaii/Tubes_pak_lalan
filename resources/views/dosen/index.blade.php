@extends('layouts.app')
@section('title','Data Dosen')
@section('content')
<div class="card">
    <div style="display:flex;justify-content:space-between;gap:12px;align-items:center;flex-wrap:wrap">
        <div><h3>Daftar Dosen</h3><p class="muted">Kelola data dosen pengajar.</p></div>
        <a class="btn btn-primary" href="{{ route('dosen.create') }}">+ Tambah Dosen</a>
    </div>
    <form class="searchbar" method="GET">
        <input name="search" value="{{ $search }}" placeholder="Cari NIDN atau nama dosen">
        <button class="btn btn-secondary">Cari</button>
    </form>
    <div class="table-wrap"><table><thead><tr><th>NIDN</th><th>Nama Dosen</th><th>Aksi</th></tr></thead><tbody>
    @forelse($dosens as $dosen)
        <tr><td>{{ $dosen->nidn }}</td><td>{{ $dosen->nama }}</td><td class="actions"><a class="btn btn-secondary" href="{{ route('dosen.show',$dosen) }}">Detail</a><a class="btn btn-warning" href="{{ route('dosen.edit',$dosen) }}">Edit</a><form method="POST" action="{{ route('dosen.destroy',$dosen) }}" onsubmit="return confirm('Hapus data dosen ini?')">@csrf @method('DELETE')<button class="btn btn-danger">Hapus</button></form></td></tr>
    @empty<tr><td colspan="3" class="empty">Data dosen belum ada.</td></tr>@endforelse
    </tbody></table></div><div class="pagination">{{ $dosens->links() }}</div>
</div>
@endsection
