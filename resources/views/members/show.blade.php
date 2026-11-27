<x-layouts.app title="Detail Anggota">
<div style="background:white;padding:30px;border-radius:12px;margin-top:30px;max-width:850px">
<h2 style="color:#1e40af">Detail Anggota Perpustakaan</h2>
<p><a href="/members" style="color:#475569">Kembali ke Daftar Anggota</a></p>
<table style="width:100%;border-collapse:collapse;margin-top:20px">
<tr><th style="text-align:left;padding:12px;border:1px solid #ddd">Nama Anggota</th><td style="padding:12px;border:1px solid #ddd">{{ $member->nama_anggota }}</td></tr>
<tr><th style="text-align:left;padding:12px;border:1px solid #ddd">Alamat</th><td style="padding:12px;border:1px solid #ddd">{{ $member->alamat }}</td></tr>
<tr><th style="text-align:left;padding:12px;border:1px solid #ddd">Nomor Telepon</th><td style="padding:12px;border:1px solid #ddd">{{ $member->nomor_telepon }}</td></tr>
<tr><th style="text-align:left;padding:12px;border:1px solid #ddd">Email</th><td style="padding:12px;border:1px solid #ddd">{{ $member->email }}</td></tr>
<tr><th style="text-align:left;padding:12px;border:1px solid #ddd">Tanggal Daftar</th><td style="padding:12px;border:1px solid #ddd">{{ $member->tanggal_daftar }}</td></tr>
<tr><th style="text-align:left;padding:12px;border:1px solid #ddd">Status Anggota</th><td style="padding:12px;border:1px solid #ddd">{{ $member->status_anggota }}</td></tr>
<tr><th style="text-align:left;padding:12px;border:1px solid #ddd">Jumlah Peminjaman</th><td style="padding:12px;border:1px solid #ddd">{{ $member->loans_count }}</td></tr>
</table>
<p style="margin-top:20px"><a href="/members/{{ $member->id }}/edit" style="display:inline-block;background:#f59e0b;color:white;padding:9px 16px;text-decoration:none;border-radius:5px">Ubah Data Anggota</a></p>
</div>
</x-layouts.app>