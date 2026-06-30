@extends('layouts.app')
@section('title','Detail Jadwal')
@section('content')
<div class="card"><h3>Detail Jadwal</h3><p><b>Mata Kuliah:</b> {{ $jadwal->mataKuliah->nama_matakuliah ?? '-' }}</p><p><b>Dosen:</b> {{ $jadwal->dosen->nama ?? '-' }}</p><p><b>Kelas:</b> {{ $jadwal->kelas }}</p><p><b>Hari/Jam:</b> {{ $jadwal->hari }}, {{ $jadwal->jam }}</p><a class="btn btn-secondary" href="{{ route('jadwal.index') }}">Kembali</a></div>
@endsection
