@extends('layouts.app')

@section('title','Edit Kelas')

@section('content')
<div class="card">
  <h1>Edit Kelas</h1>

  <form action="{{ route('kelas.update', $kela) }}" method="POST">
    @csrf
    @method('PUT')

    <div style="margin-bottom:10px">
      <label>Nama *</label><br>
      <input type="text" name="nama" value="{{ old('nama', $kela->nama) }}" required style="padding:8px;width:100%;border-radius:6px">
    </div>

    <div style="margin-bottom:10px">
      <label>Jurusan</label><br>
      <input type="text" name="jurusan" value="{{ old('jurusan', $kela->jurusan) }}" style="padding:8px;width:100%;border-radius:6px">
    </div>

    <div>
      <button class="btn" type="submit">Perbarui</button>
      <a href="{{ route('kelas.index') }}" style="margin-left:12px;color:#f6e27f">Batal</a>
    </div>
  </form>
</div>
@endsection