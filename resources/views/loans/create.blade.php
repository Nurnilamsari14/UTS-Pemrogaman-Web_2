<x-layouts.app title="Tambah Peminjaman">
<div style="background:white;padding:30px;border-radius:12px;margin-top:30px;max-width:800px">
<h2 style="color:#1e40af">Tambah Data Peminjaman</h2>
<p style="color:#64748b;margin-bottom:24px">Pilih anggota dan buku yang akan dipinjam.</p>
@if ($errors->any())
<div style="background:#fee2e2;color:#991b1b;padding:12px;border-radius:6px;margin-bottom:18px">
<strong>Periksa kembali data berikut:</strong>
<ul style="margin-left:20px">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
</div>
@endif
<form action="/loans" method="POST">
@csrf
<label for="member_id">Anggota</label>
<select id="member_id" name="member_id" required style="display:block;width:100%;padding:11px;margin-bottom:16px">
<option value="">-- Pilih Anggota --</option>
@foreach ($members as $member)
<option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>{{ $member->nama_anggota }}</option>
@endforeach
</select>
<label for="book_id">Buku</label>
<select id="book_id" name="book_id" required style="display:block;width:100%;padding:11px;margin-bottom:16px">
<option value="">-- Pilih Buku --</option>
@foreach ($books as $book)
<option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>{{ $book->judul_buku }} (Stok: {{ $book->stok }})</option>
@endforeach
</select>
<label for="tanggal_pinjam">Tanggal Pinjam</label>
<input type="date" id="tanggal_pinjam" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" required style="display:block;width:100%;padding:11px;margin-bottom:16px">
<label for="tanggal_jatuh_tempo">Tanggal Jatuh Tempo</label>
<input type="date" id="tanggal_jatuh_tempo" name="tanggal_jatuh_tempo" value="{{ old('tanggal_jatuh_tempo') }}" required style="display:block;width:100%;padding:11px;margin-bottom:16px">
<label for="tanggal_kembali">Tanggal Kembali (boleh kosong)</label>
<input type="date" id="tanggal_kembali" name="tanggal_kembali" value="{{ old('tanggal_kembali') }}" style="display:block;width:100%;padding:11px;margin-bottom:16px">
<label for="status_peminjaman">Status Peminjaman</label>
<select id="status_peminjaman" name="status_peminjaman" required style="display:block;width:100%;padding:11px;margin-bottom:16px">
<option value="Dipinjam" {{ old('status_peminjaman', 'Dipinjam') == 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
<option value="Dikembalikan" {{ old('status_peminjaman') == 'Dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
<option value="Terlambat" {{ old('status_peminjaman') == 'Terlambat' ? 'selected' : '' }}>Terlambat</option>
</select>
<label for="denda">Denda (Rp)</label>
<input type="number" id="denda" name="denda" min="0" step="0.01" value="{{ old('denda', 0) }}" required style="display:block;width:100%;padding:11px;margin-bottom:16px">
<label for="keterangan">Keterangan (opsional)</label>
<textarea id="keterangan" name="keterangan" rows="3" style="display:block;width:100%;padding:11px;margin-bottom:22px">{{ old('keterangan') }}</textarea>
<button type="submit" style="background:#16a34a;color:white;padding:11px 20px;border:0;border-radius:6px">Simpan Peminjaman</button>
<a href="/loans" style="margin-left:8px;color:#475569">Kembali</a>
</form></div>
</x-layouts.app>