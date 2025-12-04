<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>@yield('title', 'Absensi Mahasiswa')</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body{
        font-family:system-ui,Segoe UI,Roboto,Helvetica,Arial;
        margin:24px;
        background:#0b0b0b;
        color:#f5e6c6
    }
    .container{max-width:1100px;margin:0 auto}

    /* NAVBAR */
    .navbar{
        display:flex;
        gap:16px;
        margin-bottom:20px;
        padding:12px 0;
        border-bottom:1px solid rgba(245,230,198,0.06);
        align-items:center;
    }
    .navbar a{
        color:#f5e6c6;
        text-decoration:none;
        font-weight:600;
        padding:6px 10px;
        border-radius:4px;
        transition:0.15s;
    }
    .navbar a:hover{
        background:#b8892f;
        color:#0b0b0b;
    }
    .navbar .brand{ color:#d4af37; font-weight:800; margin-right:18px; }

    .card{
        background:#111;
        border:2px solid #b8892f;
        padding:18px;
        border-radius:8px;
        box-shadow:0 6px 20px rgba(184,137,47,0.08)
    }
    .btn{
        background:linear-gradient(90deg,#b8892f,#a56f25);
        color:#0b0b0b;
        padding:8px 12px;
        border-radius:6px;
        border:none;
        font-weight:700;
        text-decoration:none
    }
    a.text-gold{color:#f5e6c6;text-decoration:none}
    table{width:100%;border-collapse:collapse}
    th,td{
        padding:8px;
        border:1px solid rgba(255,255,255,0.06);
        text-align:left
    }
    th{
        background:#0d0d0d;
        color:#f5e6c6
    }

    @media (max-width:720px){
      .navbar{flex-wrap:wrap; gap:8px;}
    }
  </style>
  @stack('styles')
</head>
<body>

  <div class="container">

    <!-- NAVBAR (single source of truth) -->
    <nav class="navbar" role="navigation" aria-label="Main navigation">
      <div class="brand"><a href="{{ route('dashboard') }}" style="color:inherit;text-decoration:none">Absensi</a></div>

      <a href="{{ route('dashboard') }}">Dashboard</a>
      <a href="{{ route('pertemuan.index') }}">Pertemuan</a>
      <a href="{{ route('mahasiswa.index') }}">Mahasiswa</a>
      <a href="{{ route('kelas.index') }}">Kelas</a>
    </nav>
    <!-- END NAVBAR -->

    @yield('content')
  </div>

  @stack('scripts')
</body>
</html>