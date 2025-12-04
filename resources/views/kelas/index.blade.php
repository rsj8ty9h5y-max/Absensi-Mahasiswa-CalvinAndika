@extends('layouts.app')

@section('title','Daftar Kelas')

@section('content')
<div class="card">
  <h1>Daftar Kelas</h1>

  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
    <small>Manajemen Kelas</small>
    <div>
      <a class="btn" href="{{ route('kelas.create') }}">+ Tambah Kelas</a>
    </div>
  </div>

  @if($kelases->count())
    <table>
      <thead>
        <tr><th>No</th><th>Nama</th><th>Jurusan</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        @foreach($kelases as $i=>$k)
        <tr>
          <td>{{ $kelases->firstItem() + $i }}</td>
          <td>{{ $k->nama }}</td>
          <td>{{ $k->jurusan ?? '-' }}</td>
          <td>
            <a href="{{ route('kelas.edit', $k) }}" style="color:#d4af37">Edit</a>
            <form action="{{ route('kelas.destroy', $k) }}" method="POST" style="display:inline;margin-left:8px" onsubmit="return confirm('Hapus kelas ini?')">
              @csrf
              @method('DELETE')
              <button type="submit" style="background:#b21f2d;color:#fff;padding:6px 8px;border-radius:6px;border:none;cursor:pointer">Hapus</button>
            </form>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>

    <div style="margin-top:12px">
      {{ $kelases->links() }}
    </div>
  @else
    <p>Belum ada data kelas. Klik tombol Tambah Kelas untuk menambahkan.</p>
  @endif
</div>
@endsection