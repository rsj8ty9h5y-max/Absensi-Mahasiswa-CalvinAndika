<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Detail Pertemuan</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body{font-family:Inter,system-ui;background:#0e0e0e;color:#eee;padding:28px}
    .wrap{max-width:1000px;margin:0 auto;background:#121212;padding:20px;border-radius:10px;border:1px solid rgba(212,175,55,0.08)}
    h1{color:#d4af37}
    .btn{background:#d4af37;padding:8px 12px;border-radius:6px;border:none;cursor:pointer;color:#000;font-weight:bold;text-decoration:none;display:inline-block}
    .muted{color:#bbb}
    table{width:100%;border-collapse:collapse;margin-top:14px}
    th,td{padding:8px;border-bottom:1px solid rgba(255,255,255,0.04);text-align:left}
    th{background:#141414;color:#f6e27f}
    .small{font-size:13px;color:#ccc}
    .actions{display:flex;gap:8px;align-items:center}
    .info-box{background:rgba(255,255,255,0.02);padding:12px;border-radius:8px;margin-top:12px}
    .top-row{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
    .qr-thumb{width:220px;height:220px;object-fit:contain;border-radius:6px;border:1px solid rgba(255,255,255,0.03)}
    @media(max-width:820px){ .top-row{flex-direction:column;align-items:flex-start} .qr-thumb{width:160px;height:160px} }

    /* tambahan styling untuk tombol export agar tidak mepet */
    .export-row{ display:flex; gap:10px; align-items:center; flex-wrap:wrap; margin-top:12px }
    .btn-secondary{ background:transparent; border:1px solid rgba(212,175,55,0.12); color:#d4af37; padding:8px 12px; border-radius:6px; cursor:pointer; }
    @media(max-width:520px){
      .btn, .btn-secondary{ width:100%; text-align:center; }
    }
  </style>
</head>
<body>
  <div class="wrap">
    <h1>Detail Pertemuan</h1>

    <p><strong>Pertemuan ke:</strong> {{ $pertemuan->pertemuan_ke ?? '-' }}</p>
    <p><strong>Tanggal:</strong> {{ $pertemuan->tanggal ?? '-' }}</p>
    <p><strong>Lokasi:</strong> {{ $pertemuan->lokasi ?? '-' }}</p>

    <div class="actions" style="margin-top:8px">
      {{-- Generate QR --}}
      <form action="{{ route('pertemuan.generate_qr', $pertemuan) }}" method="POST" style="display:inline">
        @csrf
        <input type="hidden" name="minutes" value="60">
        <button type="submit" class="btn">Generate QR (60m)</button>
      </form>

      <a href="{{ route('pertemuan.edit', $pertemuan) }}" class="btn" style="background:#f6e27f;color:#000;font-weight:700">Edit Pertemuan</a>

      <a href="{{ route('pertemuan.index') }}" style="color:#f6e27f;margin-left:6px">Kembali ke Daftar</a>
    </div>

    @php
        $expired = $pertemuan->qr_expire_at ? \Carbon\Carbon::parse($pertemuan->qr_expire_at)->isPast() : true;
        $targetUrl = route('scan.token', ['token' => $pertemuan->qr_code]);
        // gunakan qrserver (lebih andal daripada google chart)
        $googleQrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=' . urlencode($targetUrl);
    @endphp

    <div class="top-row" style="margin-top:18px">
      <div style="flex:1;min-width:260px">
        @if($pertemuan->qr_code && !$expired)
          <div class="info-box">
            <h3 style="margin:0 0 8px 0;color:#f6e27f">QR Code Aktif</h3>
            <img src="{{ $googleQrUrl }}" alt="QR Code" class="qr-thumb">
            <div class="small" style="margin-top:8px">Expire at: {{ $pertemuan->qr_expire_at }}</div>
            <a href="{{ $targetUrl }}" style="color:#d4af37;display:block;margin-top:8px" target="_blank">Buka link scan (test)</a>
          </div>
        @else
          <div class="info-box">
            <div class="small">Belum ada QR atau sudah kadaluarsa. Tekan <strong>Generate QR (60m)</strong> untuk membuat QR baru.</div>
          </div>
        @endif
      </div>

      <div style="margin-bottom:12px;display:flex;gap:8px;align-items:center">
  <a href="{{ route('pertemuan.index') }}" style="background:transparent;border:1px solid #d4af37;color:#d4af37;padding:8px 10px;border-radius:6px;text-decoration:none">← Kembali ke Daftar Pertemuan</a>

  <a href="{{ route('dashboard') }}" style="background:#d4af37;color:#000;padding:8px 10px;border-radius:6px;text-decoration:none;font-weight:700">Dashboard</a>

  <a href="{{ route('kelas.index') }}" style="background:transparent;border:1px solid #b8892f;color:#b8892f;padding:8px 10px;border-radius:6px;text-decoration:none">Daftar Kelas</a>
</div>

      <div style="width:360px;min-width:220px">
        <div class="info-box">
          <div class="small"><strong>Ringkasan:</strong></div>
          @php
            // gunakan koleksi absensi jika ada, fallback ke empty array
            $absensis = $pertemuan->absensis ?? collect([]);
            $total = $absensis->count();
            $hadir = $absensis->where('status','hadir')->count();
          @endphp
          <div style="margin-top:8px">
            <div class="small">Total Absen: <strong style="color:#fff">{{ $total }}</strong></div>
            <div class="small">Hadir: <strong style="color:#fff">{{ $hadir }}</strong></div>
            <div class="small">QR Token: <code style="color:#d4af37;word-break:break-all">{{ $pertemuan->qr_code ?? '-' }}</code></div>
          </div>

          {{-- tombol unduh CSV (server-side & client-side) --}}
          <div class="export-row">
            {{-- Server-side export (pastikan route pertemuan.export_csv ada) --}}
            <a href="{{ route('pertemuan.export_csv', $pertemuan) }}" class="btn" style="background:#d4af37">Download Rekap CSV (Server)</a>

            {{-- Client-side export --}}
            <button id="downloadCsv" class="btn-secondary">Download Rekap CSV (Client)</button>
          </div>
        </div>
      </div>
    </div>

    {{-- REKAP ABSENSI --}}
    <div style="margin-top:18px">
      <h3 style="color:#f6e27f;margin-bottom:10px">Rekap Absensi</h3>

      @if($absensis->count())
        <table id="rekapTable" role="table" aria-label="Rekap Absensi">
          <thead>
            <tr><th style="width:40px">No</th><th>Nama</th><th>NIM</th><th>Status</th><th>Waktu</th></tr>
          </thead>
          <tbody>
            @foreach($absensis as $i => $a)
              <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ optional($a->mahasiswa)->nama ?? '-' }}</td>
                <td>{{ $a->nim ?? '-' }}</td>
                <td>{{ $a->status ?? '-' }}</td>
                <td>{{ $a->waktu ?? $a->created_at ?? '-' }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      @else
        <p class="muted">Belum ada yang absen untuk pertemuan ini.</p>
      @endif
    </div>

    <p style="margin-top:18px;color:#777;font-size:13px">Jika ingin export via backend (server-side CSV/XLSX), beri tahu aku — aku tambahkan route & controller singkatnya.</p>

  </div>

  <script>
    // Download table as CSV (client-side)
    function tableToCSV(table) {
      const rows = Array.from(table.querySelectorAll('tr'));
      return rows.map(row => {
        const cells = Array.from(row.querySelectorAll('th,td'));
        return cells.map(c => {
          // replace inner commas & newlines
          let txt = c.innerText.replaceAll(',', ' ').replaceAll('\n',' ');
          return '"' + txt.replaceAll('"','""') + '"';
        }).join(',');
      }).join('\n');
    }

    document.getElementById('downloadCsv')?.addEventListener('click', function(){
      const table = document.getElementById('rekapTable');
      if(!table){ alert('Tidak ada data untuk didownload.'); return; }
      const csv = tableToCSV(table);
      const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
      const url = URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;
      const date = new Date().toISOString().slice(0,19).replace('T','_');
      a.download = 'rekap_pertemuan_{{ $pertemuan->id ?? 'X' }}_' + date + '.csv';
      document.body.appendChild(a);
      a.click();
      document.body.removeChild(a);
      URL.revokeObjectURL(url);
    });
  </script>
</body>
</html>