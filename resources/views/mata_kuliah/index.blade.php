@extends('layouts.app')
@section('title','Mata Kuliah')
@section('content')
<div class="card">
    <div style="display:flex;justify-content:space-between;gap:12px;align-items:center;flex-wrap:wrap"><div><h3>Daftar Mata Kuliah</h3><p class="muted">Kelola data mata kuliah dan jumlah SKS.</p></div><a class="btn btn-primary" href="{{ route('mata-kuliah.create') }}">+ Tambah Mata Kuliah</a></div>
    <form class="searchbar" method="GET"><input name="search" value="{{ $search }}" placeholder="Cari kode atau nama mata kuliah"><button class="btn btn-secondary">Cari</button></form>
    <div class="table-wrap"><table><thead><tr><th>Kode</th><th>Nama Mata Kuliah</th><th>SKS</th><th>Aksi</th></tr></thead><tbody>
    @forelse($mataKuliahs as $mk)
    <tr><td>{{ $mk->kode_matakuliah }}</td><td>{{ $mk->nama_matakuliah }}</td><td><span class="badge">{{ $mk->sks }} SKS</span></td><td class="actions"><a class="btn btn-secondary" href="{{ route('mata-kuliah.show',$mk) }}">Detail</a><a class="btn btn-warning" href="{{ route('mata-kuliah.edit',$mk) }}">Edit</a><form method="POST" action="{{ route('mata-kuliah.destroy',$mk) }}" onsubmit="return confirm('Hapus mata kuliah ini?')">@csrf @method('DELETE')<button class="btn btn-danger">Hapus</button></form></td></tr>
    @empty<tr><td colspan="4" class="empty">Data mata kuliah belum ada.</td></tr>@endforelse
    </tbody></table></div><div class="pagination">{{ $mataKuliahs->links() }}</div>
</div>
@endsection
