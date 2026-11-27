<x-layouts.app title="Tambah Anggota">

    <div class="mb-3">
        <h2>Tambah Data Anggota</h2>
        <p>Isi formulir berikut untuk mendaftarkan anggota perpustakaan.</p>

        @if ($errors->any())
            <div class="mb-3">
                <strong>Data belum dapat disimpan. Periksa kembali:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/members" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label" for="nama_anggota">Nama Anggota</label>
                <input class="form-control" type="text" id="nama_anggota" name="nama_anggota" value="{{ old('nama_anggota') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label" for="alamat">Alamat</label>
                <textarea class="form-control" id="alamat" name="alamat" rows="3" required>{{ old('alamat') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label" for="nomor_telepon">Nomor Telepon</label>
                <input class="form-control" type="text" id="nomor_telepon" name="nomor_telepon" value="{{ old('nomor_telepon') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input class="form-control" type="email" id="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label" for="tanggal_daftar">Tanggal Daftar</label>
                <input class="form-control" type="date" id="tanggal_daftar" name="tanggal_daftar" value="{{ old('tanggal_daftar', date('Y-m-d')) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label" for="status_anggota">Status Anggota</label>
                <select class="form-select" id="status_anggota" name="status_anggota" required>
                    <option value="Aktif" {{ old('status_anggota', 'Aktif') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Tidak Aktif" {{ old('status_anggota') == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Anggota
            </button>
            <a class="btn btn-warning" href="/members">Kembali</a>
        </form>
    </div>

</x-layouts.app>
