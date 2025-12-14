<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    use HasFactory;

    protected $fillable = [
        'matakuliah_id',
        'dosen_id',
        'periode_id',
        'jumlah_mhs',
    ];
    // Definisikan relasi
    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class); // Relasi dengan model Ruangan
    }

    public function hari()
    {
        return $this->belongsTo(Hari::class); // Relasi dengan model Hari
    }

    public function jam()
    {
        return $this->belongsTo(Jam::class); // Relasi dengan model Jam
    }
// relasi ke matakuliah
    public function matakuliah()
    {
        return $this->belongsTo(Matakuliah::class);
    }
// relasi ke dosen
    public function dosen()
    {
        return $this->belongsTo(Dosen::class);
    }
// relasi ke periode
    public function periode()
    {
        return $this->belongsTo(Periode::class);
    }
}
