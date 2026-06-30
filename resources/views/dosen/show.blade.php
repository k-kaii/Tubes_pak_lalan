@extends('layouts.app')
@section('title','Detail Dosen')
@section('content')
<div class="card"><h3>Detail Dosen</h3><p><b>NIDN:</b> {{ $dosen->nidn }}</p><p><b>Nama:</b> {{ $dosen->nama }}</p><a class="btn btn-secondary" href="{{ route('dosen.index') }}">Kembali</a></div>
@endsection
