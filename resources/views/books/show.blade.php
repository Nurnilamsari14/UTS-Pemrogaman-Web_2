<x-layouts.app title="Detail Buku">
<div>
<h2>Detail Buku Perpustakaan</h2>
<p><a class="btn btn-warning" href="/">Kembali ke Daftar Buku</a></p>
<table class="table table-bordered border-primary">
<tr><th>Judul Buku</th><td>{{ $book->judul_buku }}</td></tr>
<tr><th>Penulis</th><td>{{ $book->penulis }}</td></tr>
<tr><th>Penerbit</th><td>{{ $book->penerbit }}</td></tr>
<tr><th>Tahun Terbit</th><td>{{ $book->tahun_terbit }}</td></tr>
<tr><th>Stok</th><td>{{ $book->stok }}</td></tr>
</table>
<p><a class="btn btn-warning" href="/books/{{ $book->id }}/edit">Ubah Data Buku</a></p>
</div>
</x-layouts.app>