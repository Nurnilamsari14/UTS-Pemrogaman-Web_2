<x-layouts.app title="Detail Anggota">
<div>
<h2>Detail Anggota Perpustakaan</h2>
<p><a class="btn btn-warning" href="/members">Kembali ke Daftar Anggota</a></p>
<table class="table table-bordered border-primary">
<tr><th>Nama Anggota</th><td>{{ $member->nama_anggota }}</td></tr>
<tr><th>Alamat</th><td>{{ $member->alamat }}</td></tr>
<tr><th>Nomor Telepon</th><td>{{ $member->nomor_telepon }}</td></tr>
<tr><th>Email</th><td>{{ $member->email }}</td></tr>
<tr><th>Tanggal Daftar</th><td>{{ $member->tanggal_daftar }}</td></tr>
<tr><th>Status Anggota</th><td>{{ $member->status_anggota }}</td></tr>
<tr><th>Jumlah Peminjaman</th><td>{{ $member->loans_count }}</td></tr>
</table>
<p><a class="btn btn-warning" href="/members/{{ $member->id }}/edit">Ubah Data Anggota</a></p>
</div>
</x-layouts.app>