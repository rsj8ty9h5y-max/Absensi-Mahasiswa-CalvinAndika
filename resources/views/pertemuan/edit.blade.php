<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Edit Pertemuan</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body{font-family:system-ui,Segoe UI,Roboto,Arial;margin:24px;background:#0e0e0e;color:#eee}
    .card{max-width:720px;background:#111;padding:18px;border-radius:8px;border:1px solid rgba(212,175,55,0.12)}
    label{display:block;margin-top:8px;color:#f6e27f}
    input{width:100%;padding:8px;border-radius:6px;border:1px solid #333;background:#0f0f0f;color:#fff}
    .btn{margin-top:12px;padding:8px 12px;border-radius:6px;background:#d4af37;color:#000;text-decoration:none;border:none}
  </style>
</head>
<body>
  <div class="card">
    <h1>Edit Pertemuan</h1>

    @if($errors->any())
      <div style="color:#ffb3b3;margin-bottom:12px">
        <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
      </div>
    @endif

    <form method="POST" action="{{ route('pertemuan.update', $pertemuan) }}">
      @csrf
      @method('PUT')

      {{-- gunakan partial form jika sudah ada --}}
      @include('pertemuan._form')

      <div style="margin-top:12px">
        <button class="btn" type="submit">Simpan Perubahan</button>
        <a href="{{ route('pertemuan.index') }}" style="margin-left:8px;color:#f6e27f">Batal</a>
      </div>
    </form>
  </div>
</body>
</html>
