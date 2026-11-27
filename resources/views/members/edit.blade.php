<x-layouts.app title="Ubah Data Anggota">
<div style="background:white;padding:30px;border-radius:12px;margin-top:30px;max-width:750px">
<h2 style="color:#1e40af;margin-bottom:8px">Ubah Data Anggota</h2>
<p style="color:#64748b;margin-bottom:24px">Perbarui informasi anggota perpustakaan.</p>
@if ($errors->any())
<div style="background:#fee2e2;color:#991b1b;padding:12px 18px;border-radius:6px;margin-bottom:20px">
<strong>Data belum dapat diperbarui. Periksa kembali:</strong>
<ul style="margin:8px 0 0 20px">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
</div>
@endif
<form action="/members/{{ $member->id }}" method="POST">
@csrf
@method('PUT')
<div style="margin-bottom:16px"><label for="nama_anggota">Nama Anggota</label><input type="text" id="nama_anggota" name="nama_anggota" value="{{ old('nama_anggota', $member->nama_anggota) }}" required style="width:100%;padding:11px;border:1px solid #cbd5e1;border-radius:6px"></div>
<div style="margin-bottom:16px"><label for="alamat">Alamat</label><textarea id="alamat" name="alamat" rows="3" required style="width:100%;padding:11px;border:1px solid #cbd5e1;border-radius:6px">{{ old('alamat', $member->alamat) }}</textarea></div>
<div style="margin-bottom:16px"><label for="nomor_telepon">Nomor Telepon</label><input type="text" id="nomor_telepon" name="nomor_telepon" value="{{ old('nomor_telepon', $member->nomor_telepon) }}" required style="width:100%;padding:11px;border:1px solid #cbd5e1;border-radius:6px"></div>
<div style="margin-bottom:16px"><label for="email">Email</label><input type="email" id="email" name="email" value="{{ old('email', $member->email) }}" required style="width:100%;padding:11px;border:1px solid #cbd5e1;border-radius:6px"></div>
<div style="margin-bottom:16px"><label for="tanggal_daftar">Tanggal Daftar</label><input type="date" id="tanggal_daftar" name="tanggal_daftar" value="{{ old('tanggal_daftar', $member->tanggal_daftar) }}" required style="width:100%;padding:11px;border:1px solid #cbd5e1;border-radius:6px"></div>
<div style="margin-bottom:24px"><label for="status_anggota">Status Anggota</label><select id="status_anggota" name="status_anggota" required style="width:100%;padding:11px;border:1px solid #cbd5e1;border-radius:6px">
<option value="Aktif" {{ old('status_anggota', $member->status_anggota) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
<option value="Tidak Aktif" {{ old('status_anggota', $member->status_anggota) == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
</select></div>
<button type="submit" style="background:#2563eb;color:white;padding:11px 20px;border:0;border-radius:6px;cursor:pointer">Simpan Perubahan</button>
<a href="/members" style="margin-left:8px;color:#475569">Kembali</a>
</form>
</div>
</x-layouts.app>