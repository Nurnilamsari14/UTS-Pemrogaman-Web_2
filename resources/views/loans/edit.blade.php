<x-layouts.app title="Ubah Data Peminjaman">
<div style="background:white;padding:30px;border-radius:12px;margin-top:30px;max-width:800px">
<h2 style="color:#1e40af">Ubah Data Peminjaman</h2>
@if ($errors->any())
<div style="background:#fee2e2;color:#991b1b;padding:12px">
@foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
</div>
@endif
<form action="/loans/{{ $loan->id }}" method="POST">
@csrf
@method('PUT')
<label>Anggota</label>
<select name="member_id" required style="display:block;width:100%;padding:11px;margin-bottom:16px">
@foreach ($members as $member)
<option value="{{ $member->id }}" {{ old('member_id', $loan->member_id) == $member->id ? 'selected' : '' }}>{{ $member->nama_anggota }}</option>
@endforeach
</select>
<label>Buku</label>
<select name="book_id" required style="display:block;width:100%;padding:11px;margin-bottom:16px">
@foreach ($books as $book)
<option value="{{ $book->id }}" {{ old('book_id', $loan->book_id) == $book->id ? 'selected' : '' }}>{{ $book->judul_buku }}</option>
@endforeach
</select>
<label>Tanggal Pinjam</label>
<input type="date" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', $loan->tanggal_pinjam) }}" required>
<label>Tanggal Jatuh Tempo</label>
<input type="date" name="tanggal_jatuh_tempo" value="{{ old('tanggal_jatuh_tempo', $loan->tanggal_jatuh_tempo) }}" required>
<label>Tanggal Kembali</label>
<input type="date" name="tanggal_kembali" value="{{ old('tanggal_kembali', $loan->tanggal_kembali) }}">
<label>Status Peminjaman</label>
<select name="status_peminjaman" required>
<option value="Dipinjam" {{ old('status_peminjaman', $loan->status_peminjaman) == 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
<option value="Dikembalikan" {{ old('status_peminjaman', $loan->status_peminjaman) == 'Dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
<option value="Terlambat" {{ old('status_peminjaman', $loan->status_peminjaman) == 'Terlambat' ? 'selected' : '' }}>Terlambat</option>
</select>
<label>Denda</label>
<input type="number" name="denda" min="0" value="{{ old('denda', $loan->denda) }}" required>
<label>Keterangan</label>
<textarea name="keterangan" rows="3">{{ old('keterangan', $loan->keterangan) }}</textarea>
<button type="submit">Simpan Perubahan</button>
<a href="/loans">Kembali</a>
</form></div>
</x-layouts.app>