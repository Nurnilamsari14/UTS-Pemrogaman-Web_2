<x-layouts.app title="Detail Peminjaman">
<div>
<h2>Detail Peminjaman Buku</h2>
<p><a class="btn btn-warning" href="/loans">Kembali ke Daftar Peminjaman</a></p>
<table class="table table-bordered border-primary">
<tr><th>Nama Anggota</th><td>{{ $loan->member->nama_anggota }}</td></tr>
<tr><th>Judul Buku</th><td>{{ $loan->book ? $loan->book->judul_buku : 'Buku sudah tidak tersedia' }}</td></tr>
<tr><th>Tanggal Pinjam</th><td>{{ $loan->tanggal_pinjam }}</td></tr>
<tr><th>Tanggal Jatuh Tempo</th><td>{{ $loan->tanggal_jatuh_tempo }}</td></tr>
<tr><th>Tanggal Kembali</th><td>{{ $loan->tanggal_kembali ?? '-' }}</td></tr>
<tr><th>Status Peminjaman</th><td>{{ $loan->status_peminjaman }}</td></tr>
<tr><th>Denda</th><td>Rp {{ number_format($loan->denda) }}</td></tr>
<tr><th>Keterangan</th><td>{{ $loan->keterangan ?? '-' }}</td></tr>
</table>
<p><a class="btn btn-warning" href="/loans/{{ $loan->id }}/edit">Ubah Data Peminjaman</a></p>
</div>
</x-layouts.app>