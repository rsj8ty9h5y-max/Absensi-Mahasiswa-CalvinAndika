<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pertemuan;
use App\Models\Absensi;
use App\Models\Mahasiswa;
use Carbon\Carbon;

class ScanController extends Controller
{
    // Tampilkan form absen (public token)
    public function form($token)
    {
        $pertemuan = Pertemuan::where('qr_code', $token)->first();

        if (! $pertemuan) {
            abort(404, 'QR tidak valid.');
        }

        if ($pertemuan->qr_expire_at && Carbon::parse($pertemuan->qr_expire_at)->isPast()) {
            return view('scan.expired', compact('pertemuan'));
        }

        return view('scan.form', compact('pertemuan'));
    }

    // Simpan absensi (POST)
    public function store(Request $request, $token)
    {
        $pertemuan = Pertemuan::where('qr_code', $token)->firstOrFail();

        if ($pertemuan->qr_expire_at && Carbon::parse($pertemuan->qr_expire_at)->isPast()) {
            return back()->with('error', 'QR sudah kadaluarsa.');
        }

        $data = $request->validate([
            'nim' => 'required|string|max:50',
        ]);

        $nim = trim($data['nim']);
        $mahasiswa = Mahasiswa::where('nim', $nim)->first();

        $exists = Absensi::where('pertemuan_id', $pertemuan->id)
            ->where(function($q) use ($mahasiswa, $nim) {
                if ($mahasiswa) $q->where('mahasiswa_id', $mahasiswa->id);
                else $q->where('nim', $nim);
            })->exists();

        if ($exists) {
            return back()->with('error', 'Sudah terdaftar hadir.');
        }

        $insert = [
            'pertemuan_id' => $pertemuan->id,
            'nim' => $nim,
            'status' => 'hadir',
            'waktu' => now(),
            'tanggal' => $pertemuan->tanggal ?? now()->toDateString(),
        ];

        if ($mahasiswa) $insert['mahasiswa_id'] = $mahasiswa->id;

        Absensi::create($insert);

        return back()->with('success', 'Absensi tercatat. Terima kasih.');
    }
}