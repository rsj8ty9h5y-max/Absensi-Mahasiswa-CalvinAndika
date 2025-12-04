<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    use HasFactory;

    protected $fillable = [
        'pertemuan_id',
        'mahasiswa_id',
        'nim',
        'tanggal',
        'waktu',
        'status',
        'keterangan',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    // <-- tambahkan relasi pertemuan ini
    public function pertemuan()
    {
        return $this->belongsTo(Pertemuan::class);
    }
}
