<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Scheduler extends Model
{
    use HasFactory;

    // Fungsi relasi ke Jadwal
    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class); // Asumsikan ada model Matakuliah
    }

    // Fungsi relasi ke Ruangan
    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class); // Asumsikan ada model Ruangan
    }

    // Fungsi relasi ke Hari
    public function hari()
    {
        return $this->belongsTo(Hari::class); // Asumsikan ada model Hari
    }

    // Fungsi relasi ke Jam
    public function jam()
    {
        return $this->belongsTo(Jam::class); // Asumsikan ada model Jam
    }
}
