<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Edit Mahasiswa</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    :root { --gold:#d4af37; --gold-light:#f6e27f; --black:#0e0e0e; --dark:#111; --light:#f5f5f5; }
    body{font-family:Segoe UI,Roboto,Arial;background:var(--black);color:var(--light);padding:28px}
    .card{max-width:700px;margin:0 auto;background:var(--dark);padding:24px;border-radius:10px;border:2px solid var(--gold)}
    h1{color:var(--gold);margin-bottom:16px}
    label{display:block;margin:8px 0 4px;color:#f3e7c2}
    input[type="text"]{width:100%;padding:10px;border-radius:6px;border:1px solid #333;background:#0f0f0f;color:#fff;margin-bottom:12px}
    .btn{background:var(--gold);color:var(--black);padding:10px 14px;border-radius:6px;border:none;font-weight:700;cursor:pointer}
    .btn:hover{background:var(--gold-light)}
    a.cancel{margin-left:10px;color:var(--gold);text-decoration:none}
  </style>
</head>
<body>
  <div class="card">
    <h1>Edit Mahasiswa</h1>

    @if($errors->any())
      <div style="background:rgba(255,0,0,0.08);padding:10px;border-radius:6px;margin-bottom:10px">
        <ul>@foreach($errors->all() as $err)<li style="color:#f5c6c6">{{ $err }}</li>@endforeach</ul>
      </div>
    @endif

    <form method="POST" action="{{ route('mahasiswa.update', $mahasiswa) }}">
      @csrf
      @method('PUT')

      <label>Nama</label>
      <input name="nama" type="text" value="{{ old('nama', $mahasiswa->nama) }}">

      <label>NIM</label>
      <input name="nim" type="text" value="{{ old('nim', $mahasiswa->nim) }}">

      <label>Kelas</label>
      <input name="kelas" type="text" value="{{ old('kelas', $mahasiswa->kelas) }}">

      <label>Jurusan</label>
      <input name="jurusan" type="text" value="{{ old('jurusan', $mahasiswa->jurusan) }}">

      <div style="margin-top:12px">
        <button class="btn" type="submit">Update</button>
        <a class="cancel" href="{{ route('mahasiswa.index') }}">Batal</a>
      </div>
    </form>
  </div>
</body>
</html>