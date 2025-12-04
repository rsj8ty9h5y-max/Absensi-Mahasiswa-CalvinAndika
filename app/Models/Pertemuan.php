<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pertemuan extends Model
{
    use HasFactory;

    protected $fillable = [
        'kelas_id',
        'pertemuan_ke',
        'tanggal',
        'qr_code',
        'qr_expire_at',
        'lokasi',
    ];

    // Relasi: satu pertemuan memiliki banyak absensi
    public function absensis()
    {
        return $this->hasMany(Absensi::class);
    }

    // Relasi: pertemuan milik satu kelas (opsional)
    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }
}