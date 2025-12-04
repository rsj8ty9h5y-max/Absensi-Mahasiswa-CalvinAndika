@extends('layouts.app')

@section('title','Dashboard')

@section('content')
<div style="max-width:1100px;margin:0 auto;padding:16px">

  <h1 style="color:#d4af37;margin-bottom:8px">Dashboard</h1>
  <p style="color:#bbb;margin-top:0">Ringkasan singkat sistem absensi</p>

  <div style="display:flex;gap:14px;flex-wrap:wrap;margin-top:18px">
    <div style="flex:1;min-width:220px;background:#121212;padding:16px;border-radius:10px;border:1px solid rgba(212,175,55,0.06)">
      <div style="color:#f6e27f;font-weight:700">Total Mahasiswa</div>
      <div style="font-size:28px;color:#fff;margin-top:6px">{{ $totalMahasiswa }}</div>
    </div>

    <!-- di dalam .top atau header bar tempat tombol 'Tambah Pertemuan' berada -->
<div style="display:flex;gap:8px;align-items:center">
  <a href="{{ route('dashboard') }}" style="background:#d4af37;color:#000;padding:8px 10px;border-radius:6px;text-decoration:none;font-weight:700">Dashboard</a>

  <!-- jika ada halaman kelas -->
  <a href="{{ route('kelas.index') }}" style="background:transparent;border:1px solid #d4af37;color:#d4af37;padding:8px 10px;border-radius:6px;text-decoration:none">Daftar Kelas</a>

  <a href="{{ route('pertemuan.create') }}" class="btn" style="margin-left:6px">+ Tambah Pertemuan</a>
</div>

    <div style="flex:1;min-width:220px;background:#121212;padding:16px;border-radius:10px;border:1px solid rgba(212,175,55,0.06)">
      <div style="color:#f6e27f;font-weight:700">Total Pertemuan</div>
      <div style="font-size:28px;color:#fff;margin-top:6px">{{ $totalPertemuan }}</div>
    </div>

    <div style="flex:1;min-width:220px;background:#121212;padding:16px;border-radius:10px;border:1px solid rgba(212,175,55,0.06)">
      <div style="color:#f6e27f;font-weight:700">Absen Hari Ini</div>
      <div style="font-size:28px;color:#fff;margin-top:6px">{{ $absenHariIni }}</div>
    </div>
  </div>

  <div style="display:flex;gap:18px;flex-wrap:wrap;margin-top:22px">
    <div style="flex:2;min-width:320px;background:#0f0f0f;padding:14px;border-radius:10px;border:1px solid rgba(255,255,255,0.03)">
      <h3 style="margin:4px 0 12px;color:#f6e27f">Grafik Kehadiran (8 pertemuan terakhir)</h3>
      <canvas id="chartHadir" height="160" style="width:100%"></canvas>
    </div>

    <div style="flex:1;min-width:260px;background:#0f0f0f;padding:14px;border-radius:10px;border:1px solid rgba(255,255,255,0.03)">
      <h3 style="margin:4px 0 10px;color:#f6e27f">Recent Absensi</h3>
      @if($recentAbsensi->count())
        <ul style="list-style:none;padding:0;margin:0">
          @foreach($recentAbsensi as $r)
            <li style="padding:8px 0;border-bottom:1px solid rgba(255,255,255,0.03);color:#ddd">
              <div style="font-weight:600">{{ optional($r->mahasiswa)->nama ?? '-' }}</div>
              <div style="font-size:13px;color:#bbb">
                {{ $r->nim ?? optional($r->mahasiswa)->nim ?? '-' }} · {{ $r->status ?? '-' }}
                <div style="font-size:12px;color:#999">
                  {{-- aman: optional() digunakan untuk pertemuan yang mungkin null --}}
                  @php
                    $per = optional($r->pertemuan);
                    $perLabel = $per->pertemuan_ke ? 'Pert. '.$per->pertemuan_ke : ($per->id ? 'Pertemuan ID '.$per->id : '-');
                  @endphp
                  {{ $perLabel }} — {{ $r->waktu ?? $r->created_at }}
                </div>
              </div>
            </li>
          @endforeach
        </ul>
      @else
        <p style="color:#999">Belum ada absensi.</p>
      @endif
    </div>
  </div>

</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  (function(){
    const labels = {!! json_encode($chartLabels) !!};
    const data = {!! json_encode($chartData) !!};

    const ctx = document.getElementById('chartHadir').getContext('2d');

    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: labels,
        datasets: [{
          label: 'Jumlah Hadir',
          data: data,
          backgroundColor: 'rgba(212,175,55,0.9)',
          borderColor: 'rgba(212,175,55,1)',
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        scales: {
          x: {
            ticks: { color: '#eee' },
            grid: { display: false }
          },
          y: {
            beginAtZero: true,
            ticks: { color: '#eee', stepSize: 1 },
            grid: { color: 'rgba(255,255,255,0.03)' }
          }
        },
        plugins: {
          legend: { display: false },
          tooltip: {
            backgroundColor: '#222',
            titleColor: '#fff',
            bodyColor: '#fff'
          }
        }
      }
    });
  })();
</script>
@endsection