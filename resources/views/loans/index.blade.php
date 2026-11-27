<x-layouts.app title="Daftar Peminjaman Buku">
<div style="background:white;padding:30px;border-radius:12px;margin-top:30px">
<div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:20px;flex-wrap:wrap">
<div><h2 style="color:#1e40af">Daftar Peminjaman Buku</h2><p style="color:#64748b">Data peminjaman beserta anggota dan buku yang terkait.</p></div>
<a href="/loans/create" style="background:#16a34a;color:white;padding:10px 18px;text-decoration:none;border-radius:6px">+ Tambah Peminjaman</a></div>
@if (session("success"))<p style="background:#dcfce7;color:#166534;padding:12px">{{ session("success") }}</p>@endif
<div style="overflow-x:auto"><table style="width:100%;border-collapse:collapse">
<thead><tr style="background:#2563eb;color:white"><th>No</th><th>Nama Anggota</th><th>Judul Buku</th><th>Tanggal Pinjam</th><th>Jatuh Tempo</th><th>Tanggal Kembali</th><th>Status</th><th>Denda</th><th>Aksi</th></tr></thead><tbody>
@forelse ($loans as $loan)
<tr>
<td>{{ $loop->iteration }}</td><td>{{ $loan->member->nama_anggota }}</td><td>{{ $loan->book ? $loan->book->judul_buku : "Buku sudah tidak tersedia" }}</td>
<td>{{ $loan->tanggal_pinjam }}</td><td>{{ $loan->tanggal_jatuh_tempo }}</td><td>{{ $loan->tanggal_kembali ?? "-" }}</td><td>{{ $loan->status_peminjaman }}</td><td>Rp {{ number_format($loan->denda, 0, ",", ".") }}</td>
<td><a href="/loans/{{ $loan->id }}" style="background:#0f766e;color:white;padding:6px 9px;text-decoration:none;border-radius:4px;margin-right:4px">Detail</a><a href="/loans/{{ $loan->id }}/edit" style="background:#f59e0b;color:white;padding:6px 9px;text-decoration:none;border-radius:4px">Edit</a>
<form action="/loans/{{ $loan->id }}" method="POST" style="display:inline-block;margin-left:5px">@csrf @method("DELETE")
<button type="submit" onclick="return confirm('Hapus data peminjaman ini?')" style="background:#dc2626;color:white;padding:6px 9px;border:0;border-radius:4px">Hapus</button></form></td>
</tr>
@empty
<tr><td colspan="9" style="padding:15px;text-align:center">Belum ada data peminjaman.</td></tr>
@endforelse
</tbody></table></div></div>
</x-layouts.app>