<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Scan Absensi</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    :root{--gold:#d4af37;--bg:#0e0e0e;--panel:#121212;--muted:#bbb}
    body{background:var(--bg);color:#eee;font-family:Inter,system-ui;padding:28px;margin:0}
    .wrap{max-width:520px;margin:40px auto;background:var(--panel);padding:20px;border-radius:10px;border:1px solid rgba(212,175,55,0.06)}
    h1{color:var(--gold);margin:0 0 6px 0;font-size:20px}
    p.small{color:var(--muted);margin:0 0 12px 0}
    label{display:block;color:var(--gold);margin-top:10px}
    input[type="text"]{width:100%;padding:10px;border-radius:6px;border:1px solid #333;background:#0f0f0f;color:#fff;margin-top:6px;font-size:15px}
    button{margin-top:12px;background:var(--gold);color:#000;padding:10px 14px;border-radius:6px;border:none;font-weight:700;cursor:pointer}
    .msg{padding:10px;border-radius:6px;margin-top:12px}
    .msg.success{background:rgba(212,175,55,0.10);border-left:4px solid var(--gold);color:var(--gold)}
    .msg.error{background:rgba(255,70,70,0.06);border-left:4px solid #ff5a5a;color:#ffb8b8}
    a.link{color:var(--gold);text-decoration:none}
    .note{color:#ccc;font-size:13px;margin-top:8px}
  </style>
</head>
<body>
  <div class="wrap">
    <h1>Absensi — Pertemuan {{ $pertemuan->pertemuan_ke ?? '-' }}</h1>
    <p class="small">Masukkan NIM, lalu tekan Kirim. Pastikan NIM sudah terdaftar di sistem.</p>

    {{-- Flash messages --}}
    @if(session('error'))
      <div class="msg error">{{ session('error') }}</div>
    @endif
    @if(session('success'))
      <div class="msg success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
      <div class="msg error">
        <ul style="margin:0;padding-left:18px">
          @foreach($errors->all() as $e)
            <li>{{ $e }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="{{ route('scan.store', ['token' => $pertemuan->qr_code]) }}" id="absenForm" autocomplete="off">
      @csrf
      <label for="nim">NIM</label>
      <input id="nim" name="nim" type="text" inputmode="numeric" value="{{ old('nim') }}" required>

      <div class="note">Jika NIM tidak terdaftar, sistem akan menolak. Kalau ingin terima NIM tamu, beri tahu aku untuk ubah logika.</div>

      <button id="submitBtn" type="submit">Kirim Absensi</button>
    </form>

    <p style="margin-top:12px;color:#777;font-size:13px">
      Untuk dosen/admin: <a class="link" href="{{ route('pertemuan.index') }}">Kembali ke daftar pertemuan</a>.
    </p>
  </div>

  <script>
    (function(){
      const nim = document.getElementById('nim');
      const form = document.getElementById('absenForm');
      const btn = document.getElementById('submitBtn');
      if(nim) nim.focus();

      // Prevent double submit & show processing text
      form?.addEventListener('submit', function(e){
        btn.disabled = true;
        btn.innerText = 'Memproses...';
      });

      // Enter key triggers submit
      nim?.addEventListener('keydown', function(e){
        if(e.key === 'Enter') {
          e.preventDefault();
          form.requestSubmit();
        }
      });
    })();
  </script>
</body>
</html>