<x-layouts.app title="Detail Peminjaman">
<div style="background:white;padding:30px;border-radius:12px;margin-top:30px;max-width:850px">
<h2 style="color:#1e40af">Detail Peminjaman Buku</h2>
<p><a href="/loans">Kembali ke Daftar Peminjaman</a></p>
<table style="width:100%;border-collapse:collapse;margin-top:20px">
<tr><th>Nama Anggota</th><td>{{ $loan->member->nama_anggota }}</td></tr>
<tr><th>Judul Buku</th><td>{{ $loan->book ? $loan->book->judul_buku : 'Buku sudah tidak tersedia' }}</td></tr>
<tr><th>Tanggal Pinjam</th><td>{{ $loan->tanggal_pinjam }}</td></tr>
<tr><th>Tanggal Jatuh Tempo</th><td>{{ $loan->tanggal_jatuh_tempo }}</td></tr>
<tr><th>Tanggal Kembali</th><td>{{ $loan->tanggal_kembali ?? '-' }}</td></tr>
<tr><th>Status Peminjaman</th><td>{{ $loan->status_peminjaman }}</td></tr>
<tr><th>Denda</th><td>Rp {{ number_format($loan->denda) }}</td></tr>
<tr><th>Keterangan</th><td>{{ $loan->keterangan ?? '-' }}</td></tr>
</table>
<p style="margin-top:20px"><a href="/loans/{{ $loan->id }}/edit">Ubah Data Peminjaman</a></p>
</div>
</x-layouts.app>