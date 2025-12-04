@csrf
<div style="display:flex;flex-direction:column;gap:10px;color:#eee">

  <label>Pertemuan Ke</label>
  <input type="number" name="pertemuan_ke" value="{{ old('pertemuan_ke', $pertemuan->pertemuan_ke ?? '') }}" style="padding:8px;border-radius:6px;border:none;width:50%">

  <label>Tanggal</label>
  <input type="date" name="tanggal" value="{{ old('tanggal', $pertemuan->tanggal ?? '') }}" style="padding:8px;border-radius:6px;border:none;width:50%">

  <label>Lokasi</label>
  <input type="text" name="lokasi" value="{{ old('lokasi', $pertemuan->lokasi ?? '') }}" style="padding:8px;border-radius:6px;border:none;width:80%">

</div>