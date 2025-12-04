<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\Pertemuan;
use App\Models\Absensi;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // totals
        $totalMahasiswa = Mahasiswa::count();
        $totalPertemuan = Pertemuan::count();

        // absen hari ini (pakai kolom tanggal jika ada, fallback ke created_at)
        $today = Carbon::today()->toDateString();
        $absenHariIni = Absensi::whereDate('tanggal', $today)
            ->orWhere(function($q) use ($today) {
                $q->whereNull('tanggal')
                  ->whereDate('created_at', $today);
            })->count();

        // Ambil 8 pertemuan terakhir (urut by tanggal desc). 
        // Tambahkan hadirs_count via withCount untuk menghindari N+1.
        $pertemuans = Pertemuan::orderBy('tanggal', 'desc')
            ->take(8)
            ->withCount(['absensis as hadir_count' => function ($q) {
                $q->where('status', 'hadir');
            }])
            ->get()
            ->sortBy('tanggal'); // supaya grafik dari paling lama -> terbaru (kiri->kanan)

        // Siapkan array untuk chart (selalu array)
        $chartLabels = $pertemuans->map(fn($p) => $p->pertemuan_ke ? 'Pert. '.$p->pertemuan_ke : 'ID '.$p->id)->values()->all();
        $chartData   = $pertemuans->map(fn($p) => (int) $p->hadir_count)->values()->all();

        // recent absensi (5 terakhir) eager-load relasi mahasiswa & pertemuan
        $recentAbsensi = Absensi::with(['mahasiswa', 'pertemuan'])
            ->orderBy('waktu', 'desc')
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'totalMahasiswa',
            'totalPertemuan',
            'absenHariIni',
            'chartLabels',
            'chartData',
            'recentAbsensi'
        ));
    }
}