<x-layouts.app title="Ubah Data Peminjaman">
    <h2>Ubah Data Peminjaman</h2>

    <form action="/loans/{{ $loan->id }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="member_id" class="form-label">Anggota</label>
            <select class="form-select @error('member_id') is-invalid @enderror" id="member_id" name="member_id">
                @foreach ($members as $member)
                    <option value="{{ $member->id }}" {{ old('member_id', $loan->member_id) == $member->id ? 'selected' : '' }}>{{ $member->nama_anggota }}</option>
                @endforeach
            </select>
            @error('member_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="book_id" class="form-label">Buku</label>
            <select class="form-select @error('book_id') is-invalid @enderror" id="book_id" name="book_id">
                @foreach ($books as $book)
                    <option value="{{ $book->id }}" {{ old('book_id', $loan->book_id) == $book->id ? 'selected' : '' }}>{{ $book->judul_buku }}</option>
                @endforeach
            </select>
            @error('book_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="tanggal_pinjam" class="form-label">Tanggal Pinjam</label>
            <input type="date" class="form-control @error('tanggal_pinjam') is-invalid @enderror" id="tanggal_pinjam" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', $loan->tanggal_pinjam) }}">
            @error('tanggal_pinjam')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="tanggal_jatuh_tempo" class="form-label">Tanggal Jatuh Tempo</label>
            <input type="date" class="form-control @error('tanggal_jatuh_tempo') is-invalid @enderror" id="tanggal_jatuh_tempo" name="tanggal_jatuh_tempo" value="{{ old('tanggal_jatuh_tempo', $loan->tanggal_jatuh_tempo) }}">
            @error('tanggal_jatuh_tempo')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="tanggal_kembali" class="form-label">Tanggal Kembali</label>
            <input type="date" class="form-control @error('tanggal_kembali') is-invalid @enderror" id="tanggal_kembali" name="tanggal_kembali" value="{{ old('tanggal_kembali', $loan->tanggal_kembali) }}">
            @error('tanggal_kembali')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="status_peminjaman" class="form-label">Status Peminjaman</label>
            <select class="form-select @error('status_peminjaman') is-invalid @enderror" id="status_peminjaman" name="status_peminjaman">
                <option value="Dipinjam" {{ old('status_peminjaman', $loan->status_peminjaman) == 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                <option value="Dikembalikan" {{ old('status_peminjaman', $loan->status_peminjaman) == 'Dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                <option value="Terlambat" {{ old('status_peminjaman', $loan->status_peminjaman) == 'Terlambat' ? 'selected' : '' }}>Terlambat</option>
            </select>
            @error('status_peminjaman')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="denda" class="form-label">Denda</label>
            <input type="number" class="form-control @error('denda') is-invalid @enderror" id="denda" name="denda" min="0" step="0.01" value="{{ old('denda', $loan->denda) }}">
            @error('denda')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="keterangan" class="form-label">Keterangan</label>
            <textarea class="form-control @error('keterangan') is-invalid @enderror" id="keterangan" name="keterangan" rows="3">{{ old('keterangan', $loan->keterangan) }}</textarea>
            @error('keterangan')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <a class="btn btn-warning" href="/loans" role="button">Kembali</a>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>
</x-layouts.app>