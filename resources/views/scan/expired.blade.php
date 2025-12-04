<!doctype html>
<html>
<head><meta charset="utf-8"><title>QR Kadaluarsa</title></head>
<body style="background:#0e0e0e;color:#eee;font-family:Inter,system-ui;padding:28px">
  <div style="max-width:700px;margin:0 auto">
    <h1 style="color:#d4af37">QR Sudah Kadaluwarsa</h1>
    <p>Pertemuan: {{ $pertemuan->pertemuan_ke ?? '-' }} — Tanggal: {{ $pertemuan->tanggal ?? '-' }}</p>
    <p>Minta dosen/generator QR membuat QR baru untuk pertemuan ini.</p>
    <p><a href="{{ route('pertemuan.index') }}" style="color:#d4af37">Kembali ke daftar pertemuan</a></p>
  </div>
</body>
</html>