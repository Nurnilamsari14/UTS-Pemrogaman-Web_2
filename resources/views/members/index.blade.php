<x-layouts.app title="Daftar Anggota Perpustakaan">
<div style="background:white;padding:30px;border-radius:12px;margin-top:30px">
<div style="display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap;margin-bottom:20px">
<div><h2 style="color:#1e40af;margin-bottom:8px">Daftar Anggota Perpustakaan</h2><p style="color:#64748b">Berikut adalah seluruh data anggota yang terdaftar di perpustakaan.</p></div>
<a href="/members/create" style="background:#16a34a;color:white;padding:10px 18px;text-decoration:none;border-radius:6px">+ Tambah Anggota</a>
</div>
@if (session('success'))<div style="background:#dcfce7;color:#166534;padding:12px;border-radius:6px;margin-bottom:15px">{{ session('success') }}</div>@endif
@if (session('error'))<div style="background:#fee2e2;color:#991b1b;padding:12px;border-radius:6px;margin-bottom:15px">{{ session('error') }}</div>@endif
<div style="overflow-x:auto"><table style="width:100%;border-collapse:collapse;background:white">
<thead><tr style="background:#2563eb;color:white">
<th style="padding:12px;border:1px solid #ddd">No</th><th style="padding:12px;border:1px solid #ddd">Nama Anggota</th><th style="padding:12px;border:1px solid #ddd">Alamat</th><th style="padding:12px;border:1px solid #ddd">Nomor Telepon</th><th style="padding:12px;border:1px solid #ddd">Email</th><th style="padding:12px;border:1px solid #ddd">Tanggal Daftar</th><th style="padding:12px;border:1px solid #ddd">Status Anggota</th><th style="padding:12px;border:1px solid #ddd">Aksi</th>
</tr></thead><tbody>
@forelse ($members as $member)
<tr>
<td style="padding:10px;border:1px solid #ddd;text-align:center">{{ $loop->iteration }}</td><td style="padding:10px;border:1px solid #ddd">{{ $member->nama_anggota }}</td><td style="padding:10px;border:1px solid #ddd">{{ $member->alamat }}</td><td style="padding:10px;border:1px solid #ddd">{{ $member->nomor_telepon }}</td><td style="padding:10px;border:1px solid #ddd">{{ $member->email }}</td><td style="padding:10px;border:1px solid #ddd;text-align:center">{{ $member->tanggal_daftar }}</td><td style="padding:10px;border:1px solid #ddd;text-align:center">{{ $member->status_anggota }}</td>
<td style="padding:10px;border:1px solid #ddd;text-align:center;white-space:nowrap">
<a href="/members/{{ $member->id }}" style="display:inline-block;background:#0f766e;color:white;padding:6px 10px;text-decoration:none;border-radius:4px;margin-right:4px">Detail</a>
<a href="/members/{{ $member->id }}/edit" style="display:inline-block;background:#f59e0b;color:white;padding:6px 10px;text-decoration:none;border-radius:4px">Edit</a>
<form action="/members/{{ $member->id }}" method="POST" style="display:inline-block;margin-left:5px">@csrf @method('DELETE')
<button type="submit" onclick="return confirm('Apakah kamu yakin ingin menghapus anggota ini?')" style="background:#dc2626;color:white;padding:6px 10px;border:0;border-radius:4px;cursor:pointer">Hapus</button></form>
</td></tr>
@empty
<tr><td colspan="8" style="padding:15px;text-align:center">Belum ada data anggota.</td></tr>
@endforelse
</tbody></table></div></div>
</x-layouts.app>
