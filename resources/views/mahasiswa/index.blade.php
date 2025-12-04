@extends('layouts.app')

@section('title','Daftar Mahasiswa')

@section('content')
<div class="card">
  <h1>Daftar Mahasiswa</h1>
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
    <small>Manajemen Data Mahasiswa</small>
    <div>
      <a class="btn" href="{{ route('mahasiswa.create') }}">+ Tambah Mahasiswa</a>
      <a class="text-gold" href="{{ url()->current() }}">Refresh</a>
    </div>
  </div>

  @if($mahasiswa->count())
    <table>
      <thead>
        <tr>
          <th style="width:60px">No</th>
          <th>Nama</th>
          <th>NIM</th>
          <th>Kelas</th>
          <th style="width:220px">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($mahasiswa as $i => $m)
        <tr>
          <td>{{ $mahasiswa->firstItem() + $i }}</td>
          <td>{{ $m->nama ?? '-' }}</td>
          <td>{{ $m->nim ?? '-' }}</td>
          <td>{{ $m->kelas ?? '-' }}</td>
          <td>
            <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
              <!-- Edit -->
              <a href="{{ route('mahasiswa.edit', $m->id) }}"
                 style="display:inline-block;padding:6px 10px;border-radius:6px;border:1px solid var(--gold);color:var(--gold);text-decoration:none;font-weight:600;">
                Edit
              </a>

              <!-- Hapus -->
              <form action="{{ route('mahasiswa.destroy', $m->id) }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit"
                        onclick="return confirm('Yakin ingin menghapus mahasiswa ini?')"
                        style="padding:6px 10px;border-radius:6px;background:#7a1a1a;color:#fff;border:none;cursor:pointer;">
                  Hapus
                </button>
              </form>

              <!-- Lihat (opsional) -->
              <a href="{{ route('mahasiswa.show', $m->id) }}"
                 style="display:inline-block;padding:6px 10px;border-radius:6px;border:1px solid rgba(255,255,255,0.06);color:#eee;text-decoration:none;">
                Lihat
              </a>
            </div>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>

    <div style="margin-top:12px">
      {{ $mahasiswa->links() }}
    </div>
  @else
    <p>Belum ada data mahasiswa. Klik tombol Tambah Mahasiswa untuk menambahkan.</p>
  @endif
</div>
@endsection