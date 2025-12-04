<?php

namespace App\Http\Controllers;

use App\Models\Pertemuan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PertemuanController extends Controller
{
    // ========== LIST PER PERTEMUAN (INDEX) ==========
    public function index()
    {
        $pertemuans = Pertemuan::orderBy('tanggal', 'desc')->paginate(10);
        return view('pertemuan.index', compact('pertemuans'));
    }

    // ========== HALAMAN DETAIL (LOAD REKAP ABSENSI) ==========
    public function show(Pertemuan $pertemuan)
    {
        // Load absensi + relasi mahasiswa, urutkan terbaru
        $pertemuan->load([
            'absensis' => function ($q) {
                $q->with('mahasiswa')->orderBy('waktu', 'desc');
            }
        ]);

        return view('pertemuan.show', compact('pertemuan'));
    }

    // ========== FORM TAMBAH ==========
    public function create()
    {
        return view('pertemuan.create');
    }

    // ========== SIMPAN DATA BARU ==========
    public function store(Request $request)
    {
        $data = $request->validate([
            'kelas_id' => 'nullable|integer',
            'pertemuan_ke' => 'nullable|integer',
            'tanggal' => 'nullable|date',
            'lokasi' => 'nullable|string|max:255',
        ]);

        Pertemuan::create($data);

        return redirect()->route('pertemuan.index')
            ->with('success', 'Pertemuan berhasil ditambahkan.');
    }

    // ========== FORM EDIT ==========
    public function edit(Pertemuan $pertemuan)
    {
        return view('pertemuan.edit', compact('pertemuan'));
    }

    // ========== UPDATE DATA ==========
    public function update(Request $request, Pertemuan $pertemuan)
    {
        $data = $request->validate([
            'kelas_id' => 'nullable|integer',
            'pertemuan_ke' => 'nullable|integer',
            'tanggal' => 'nullable|date',
            'lokasi' => 'nullable|string|max:255',
        ]);

        $pertemuan->update($data);

        return redirect()->route('pertemuan.index')
            ->with('success', 'Pertemuan berhasil diperbarui.');
    }

    // ========== HAPUS DATA ==========
    public function destroy(Pertemuan $pertemuan)
    {
        $pertemuan->delete();

        return redirect()->route('pertemuan.index')
            ->with('success', 'Pertemuan berhasil dihapus.');
    }

    // ============================================
    //              GENERATE QR UNTUK ABSENSI
    // ============================================
    public function generateQr(Request $request, Pertemuan $pertemuan)
    {
        // validasi minutes
        $minutes = (int) $request->validate([
            'minutes' => 'nullable|integer|min:1|max:1440',
        ])['minutes'] ?? 60;

        $token = Str::random(40);

        $pertemuan->qr_code = $token;
        $pertemuan->qr_expire_at = Carbon::now()->addMinutes($minutes);
        $pertemuan->save();

        return redirect()->route('pertemuan.show', $pertemuan)
            ->with('success', "QR berhasil dibuat. Berlaku {$minutes} menit.");
    }


    // ============================================
    //             EXPORT CSV REKAP ABSENSI
    // ============================================
    public function exportCsv(Pertemuan $pertemuan)
    {
        // load absensi + mahasiswa
        $absensis = $pertemuan->absensis()
            ->with('mahasiswa')
            ->orderBy('waktu', 'asc')
            ->get();

        $filename = sprintf(
            'rekap_pertemuan_%s_%s.csv',
            $pertemuan->id,
            now()->format('Ymd_His')
        );

        $callback = function () use ($absensis) {

            $handle = fopen('php://output', 'w');

            // tulis BOM supaya Excel (Windows) membaca UTF-8 dengan benar
            fwrite($handle, "\xEF\xBB\xBF");

            // Header CSV
            fputcsv($handle, ['No', 'Nama', 'NIM', 'Status', 'Waktu', 'Keterangan']);

            foreach ($absensis as $i => $absen) {

                $nama = optional($absen->mahasiswa)->nama ?? '-';
                $nim  = $absen->nim ?? optional($absen->mahasiswa)->nim ?? '-';
                $status = $absen->status ?? '-';

                $waktu = $absen->waktu
                    ? Carbon::parse($absen->waktu)->toDateTimeString()
                    : ($absen->created_at ? $absen->created_at->toDateTimeString() : '-');

                $ket = $absen->keterangan ?? '-';

                fputcsv($handle, [
                    $i + 1,
                    $nama,
                    $nim,
                    $status,
                    $waktu,
                    $ket,
                ]);
            }

            fclose($handle);
        };

        return response()->streamDownload(
            $callback,
            $filename,
            [
                'Content-Type'        => 'text/csv; charset=UTF-8',
                'Content-Disposition' => "attachment; filename=\"$filename\""
            ]
        );
    }
}