@extends('layouts.app')

@section('title','Tambah Kelas')

@section('content')
<div class="card">
  <h1>Tambah Kelas</h1>

  <form action="{{ route('kelas.store') }}" method="POST">
    @csrf
    <div style="margin-bottom:10px">
      <label>Nama *</label><br>
      <input type="text" name="nama" value="{{ old('nama') }}" required style="padding:8px;width:100%;border-radius:6px">
    </div>

    <div style="margin-bottom:10px">
      <label>Jurusan</label><br>
      <input type="text" name="jurusan" value="{{ old('jurusan') }}" style="padding:8px;width:100%;border-radius:6px">
    </div>

    <div>
      <button class="btn" type="submit">Simpan</button>
      <a href="{{ route('kelas.index') }}" style="margin-left:12px;color:#f6e27f">Batal</a>
    </div>
  </form>
</div>
@endsection