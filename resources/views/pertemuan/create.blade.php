<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Tambah Pertemuan</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body{margin:0;font-family:Inter,system-ui;background:#0e0e0e;color:#eee;padding:28px}
    .wrap{max-width:800px;margin:0 auto;background:#1a1a1a;padding:20px;border-radius:10px}
    h1{color:#d4af37;margin-bottom:12px}
    button{background:#d4af37;color:#000;border:none;padding:10px 16px;border-radius:6px;font-weight:600;margin-top:16px;cursor:pointer}
    a{color:#f6e27f;margin-left:12px;text-decoration:none}
  </style>
</head>
<body>
  <div class="wrap">
    <h1>Tambah Pertemuan</h1>

    <form method="POST" action="{{ route('pertemuan.store') }}">
      @include('pertemuan._form')
      <div>
        <button type="submit">Simpan</button>
        <a href="{{ route('pertemuan.index') }}">Batal</a>
      </div>
    </form>
  </div>
</body>
</html>