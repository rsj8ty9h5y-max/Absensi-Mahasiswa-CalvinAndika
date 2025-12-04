<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Daftar Pertemuan</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    :root{--gold:#d4af37;--black:#0e0e0e;--dark:#111}
    body{margin:0;font-family:Inter,system-ui;background:var(--black);color:#eee;padding:28px}
    .wrap{max-width:960px;margin:0 auto;background:var(--dark);padding:20px;border-radius:12px;border:1px solid rgba(212,175,55,0.12)}
    .title{color:var(--gold);font-size:28px;font-weight:700;margin-bottom:6px}
    .top{display:flex;justify-content:space-between;align-items:center}
    a.btn{background:var(--gold);color:#000;padding:8px 12px;border-radius:6px;text-decoration:none;font-weight:600}
    table{width:100%;border-collapse:collapse;margin-top:16px}
    th,td{padding:10px;border-bottom:1px solid rgba(255,255,255,0.06);vertical-align:middle}
    th{color:#f6e27f;background:#1a1a1a;text-align:left}
    .actions{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
    .btn.gold{background:var(--gold);color:#000;padding:6px 10px;border-radius:6px;border:none;font-weight:700;cursor:pointer}
    .btn.ghost{background:transparent;border:1px solid var(--gold);color:var(--gold);padding:6px 10px;border-radius:6px;text-decoration:none}
    .btn.delete{background:#7a1a1a;color:#fff;padding:6px 10px;border-radius:6px;border:none;cursor:pointer}
    .qr-thumb{width:80px;height:80px;object-fit:contain;border-radius:6px;border:1px solid rgba(255,255,255,0.04)}
    @media(max-width:700px){
      table,thead,tbody,th,td,tr{display:block}
      td{padding:8px}
      td::before{content:attr(data-label);font-weight:700;color:var(--gold);display:block;margin-bottom:6px}
    }
  </style>
</head>
<body>
  <div class="wrap">

    <!-- 🔥 TOMBOL KEMBALI KE DASHBOARD -->
    <div style="margin-bottom:16px;">
      <a href="{{ route('dashboard') }}" 
         class="btn"
         style="background:var(--gold);color:#000;font-weight:700;">
         ← Kembali ke Dashboard
      </a>
    </div>

    <div class="top">
      <div>
        <div class="title">Daftar Pertemuan</div>
        <div style="color:#bbb">Manajemen Pertemuan &amp; QR</div>
      </div>
      <div>
        <a href="{{ route('pertemuan.create') }}" class="btn">+ Tambah Pertemuan</a>
      </div>
    </div>

    {{-- Pesan sukses --}}
    @if(session('success'))
      <div style="margin-top:12px;padding:10px;background:rgba(212,175,55,0.08);border-left:4px solid var(--gold);color:#f6e27f;">
        {{ session('success') }}
      </div>
    @endif

    {{-- Daftar pertemuan --}}
    @if($pertemuans->count())
      <table>
        <thead>
          <tr>
            <th style="width:60px">No</th>
            <th>Pertemuan Ke</th>
            <th>Tanggal</th>
            <th>Lokasi</th>
            <th style="width:320px">Aksi / QR</th>
          </tr>
        </thead>
        <tbody>
          @foreach($pertemuans as $i => $p)
          <tr>
            <td data-label="No">{{ $pertemuans->firstItem() + $i }}</td>
            <td data-label="Pertemuan Ke">{{ $p->pertemuan_ke ?? '-' }}</td>
            <td data-label="Tanggal">{{ $p->tanggal ?? '-' }}</td>
            <td data-label="Lokasi">{{ $p->lokasi ?? '-' }}</td>

            <td data-label="Aksi">
              <div class="actions">

                <a class="btn ghost" href="{{ route('pertemuan.edit', $p) }}">Edit</a>

                <form action="{{ route('pertemuan.generate_qr', $p) }}" method="POST" style="display:inline">
                  @csrf
                  <input type="hidden" name="minutes" value="60">
                  <button type="submit" class="btn gold">Generate QR</button>
                </form>

                <form action="{{ route('pertemuan.destroy', $p) }}" method="POST" onsubmit="return confirm('Hapus pertemuan ini?')" style="display:inline">
                  @csrf @method('DELETE')
                  <button class="btn delete" type="submit">Hapus</button>
                </form>

                <a class="btn ghost" href="{{ route('pertemuan.show', $p) }}">Detail</a>
              </div>

              {{-- Preview QR jika aktif --}}
              @if(!empty($p->qr_code) && \Carbon\Carbon::parse($p->qr_expire_at ?? '1970-01-01')->isFuture())
                @php
                  $targetUrl = route('scan.token', ['token' => $p->qr_code]);
                  $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=120x120&data=' . urlencode($targetUrl);
                @endphp
                <div style="margin-top:8px">
                  <img src="{{ $qrUrl }}" alt="QR" class="qr-thumb">
                  <div style="color:#ccc;font-size:12px;margin-top:6px">Expire: {{ $p->qr_expire_at }}</div>
                </div>
              @endif
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>

      <div style="margin-top:12px;color:#f6e27f">{{ $pertemuans->links() }}</div>
    @else
      <p style="color:#bbb;margin-top:18px">
        Belum ada data pertemuan. Klik 
        <strong style="color:var(--gold)">Tambah Pertemuan</strong>.
      </p>
    @endif
  </div>
</body>
</html>