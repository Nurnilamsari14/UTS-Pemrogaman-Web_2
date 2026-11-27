<x-layouts.app title="Detail Buku">
<div style="background:white;padding:30px;border-radius:12px;margin-top:30px;max-width:800px">
<h2 style="color:#1e40af">Detail Buku Perpustakaan</h2>
<p><a href="/">Kembali ke Daftar Buku</a></p>
<table style="width:100%;border-collapse:collapse;margin-top:20px">
<tr><th>Judul Buku</th><td>{{ $book->judul_buku }}</td></tr>
<tr><th>Penulis</th><td>{{ $book->penulis }}</td></tr>
<tr><th>Penerbit</th><td>{{ $book->penerbit }}</td></tr>
<tr><th>Tahun Terbit</th><td>{{ $book->tahun_terbit }}</td></tr>
<tr><th>Stok</th><td>{{ $book->stok }}</td></tr>
</table>
<p style="margin-top:20px"><a href="/books/{{ $book->id }}/edit">Ubah Data Buku</a></p>
</div>
</x-layouts.app>