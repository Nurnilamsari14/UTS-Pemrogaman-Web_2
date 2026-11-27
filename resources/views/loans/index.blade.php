<x-layouts.app title="Daftar Peminjaman Buku">
<div style="background:white;padding:30px;border-radius:12px;margin-top:30px">
<div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:20px;flex-wrap:wrap"><h2 style="color:#1e40af;margin-bottom:8px">Daftar Peminjaman Buku</h2><p style="color:#64748b">Data peminjaman beserta anggota dan buku yang terkait.</p></div><a href="/loans/create" style="background:#16a34a;color:white;padding:10px 18px;text-decoration:none;border-radius:6px">+ Tambah Peminjaman</a></div>
<div style="overflow-x:auto"><table style="width:100%;border-collapse:collapse">
<thead><tr style="background:#2563eb;color:white">
<th style="padding:12px;border:1px solid #ddd">No</th><th style="padding:12px;border:1px solid #ddd">Nama Anggota</th><th style="padding:12px;border:1px solid #ddd">Judul Buku</th><th style="padding:12px;border:1px solid #ddd">Tanggal Pinjam</th><th style="padding:12px;border:1px solid #ddd">Jatuh Tempo</th><th style="padding:12px;border:1px solid #ddd">Tanggal Kembali</th><th style="padding:12px;border:1px solid #ddd">Status</th><th style="padding:12px;border:1px solid #ddd">Denda</th><th style="padding:12px;border:1px solid #ddd">Aksi</th>
</tr></thead><tbody>
@forelse ($loans as $loan)
<tr>
<td style="padding:10px;border:1px solid #ddd;text-align:center">{{ $loop->iteration }}</td>
<td style="padding:10px;border:1px solid #ddd">{{ $loan->member->nama_anggota }}</td>
<td style="padding:10px;border:1px solid #ddd">{{ $loan->book ? $loan->book->judul_buku : "Buku sudah tidak tersedia" }}</td>
<td style="padding:10px;border:1px solid #ddd">{{ $loan->tanggal_pinjam }}</td>
<td style="padding:10px;border:1px solid #ddd">{{ $loan->tanggal_jatuh_tempo }}</td>
<td style="padding:10px;border:1px solid #ddd">{{ $loan->tanggal_kembali ?? "-" }}</td>
<td style="padding:10px;border:1px solid #ddd">{{ $loan->status_peminjaman }}</td>
<td style="padding:10px;border:1px solid #ddd;text-align:right">Rp {{ number_format($loan->denda, 0, ",", ".") }}</td><td style="padding:10px;border:1px solid #ddd"><a href="/loans/{{ $loan->id }}/edit">Edit</a></td>
</tr>
@empty
<tr><td colspan="9" style="padding:15px;text-align:center">Belum ada data peminjaman.</td></tr>
@endforelse
</tbody></table></div></div>
</x-layouts.app>