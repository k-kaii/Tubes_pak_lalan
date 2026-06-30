<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $primaryKey = 'npm';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['npm', 'nidn', 'user_id', 'nama'];

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'nidn', 'nidn');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function krs()
    {
        return $this->hasMany(Kr::class, 'npm', 'npm');
    }

    public function mataKuliahs()
    {
        return $this->belongsToMany(MataKuliah::class, 'krs', 'npm', 'kode_matakuliah');
    }
}
