{{-- resources/views/mahasiswa/_form.blade.php --}}
@php
  $nim = old('nim', $mahasiswa->nim ?? '');
  $nama = old('nama', $mahasiswa->nama ?? '');
  $kelas = old('kelas', $mahasiswa->kelas ?? '');
  $jurusan = old('jurusan', $mahasiswa->jurusan ?? '');
@endphp

<div style="display:flex;flex-direction:column;gap:8px;margin-top:12px">
  <div>
    <label for="nim">NIM</label><br>
    <input id="nim" name="nim" value="{{ $nim }}" required style="padding:8px;width:100%;border-radius:6px;border:1px solid #333;background:#0b0b0b;color:#fff">
    @error('nim') <div style="color:#ffb3a7;margin-top:4px">{{ $message }}</div> @enderror
  </div>

  <div>
    <label for="nama">Nama</label><br>
    <input id="nama" name="nama" value="{{ $nama }}" required style="padding:8px;width:100%;border-radius:6px;border:1px solid #333;background:#0b0b0b;color:#fff">
    @error('nama') <div style="color:#ffb3a7;margin-top:4px">{{ $message }}</div> @enderror
  </div>

  <div>
    <label for="kelas">Kelas</label><br>
    <input id="kelas" name="kelas" value="{{ $kelas }}" style="padding:8px;width:100%;border-radius:6px;border:1px solid #333;background:#0b0b0b;color:#fff">
  </div>

  <div>
    <label for="jurusan">Jurusan</label><br>
    <input id="jurusan" name="jurusan" value="{{ $jurusan }}" style="padding:8px;width:100%;border-radius:6px;border:1px solid #333;background:#0b0b0b;color:#fff">
  </div>
</div>