<x-layouts.app title="Tambah Anggota">

    <div style="background: white; padding: 30px; border-radius: 12px; margin-top: 30px; max-width: 750px;">
        <h2 style="color: #1e40af; margin-bottom: 8px;">Tambah Data Anggota</h2>
        <p style="color: #64748b; margin-bottom: 24px;">Isi formulir berikut untuk mendaftarkan anggota perpustakaan.</p>

        @if ($errors->any())
            <div style="background: #fee2e2; color: #991b1b; padding: 12px 18px; border-radius: 6px; margin-bottom: 20px;">
                <strong>Data belum dapat disimpan. Periksa kembali:</strong>
                <ul style="margin: 8px 0 0 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/members" method="POST">
            @csrf

            <div style="margin-bottom: 16px;">
                <label for="nama_anggota" style="display: block; margin-bottom: 7px; font-weight: bold;">Nama Anggota</label>
                <input type="text" id="nama_anggota" name="nama_anggota" value="{{ old('nama_anggota') }}" required
                    style="width: 100%; padding: 11px; border: 1px solid #cbd5e1; border-radius: 6px;">
            </div>

            <div style="margin-bottom: 16px;">
                <label for="alamat" style="display: block; margin-bottom: 7px; font-weight: bold;">Alamat</label>
                <textarea id="alamat" name="alamat" rows="3" required
                    style="width: 100%; padding: 11px; border: 1px solid #cbd5e1; border-radius: 6px;">{{ old('alamat') }}</textarea>
            </div>

            <div style="margin-bottom: 16px;">
                <label for="nomor_telepon" style="display: block; margin-bottom: 7px; font-weight: bold;">Nomor Telepon</label>
                <input type="text" id="nomor_telepon" name="nomor_telepon" value="{{ old('nomor_telepon') }}" required
                    style="width: 100%; padding: 11px; border: 1px solid #cbd5e1; border-radius: 6px;">
            </div>

            <div style="margin-bottom: 16px;">
                <label for="email" style="display: block; margin-bottom: 7px; font-weight: bold;">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                    style="width: 100%; padding: 11px; border: 1px solid #cbd5e1; border-radius: 6px;">
            </div>

            <div style="margin-bottom: 16px;">
                <label for="tanggal_daftar" style="display: block; margin-bottom: 7px; font-weight: bold;">Tanggal Daftar</label>
                <input type="date" id="tanggal_daftar" name="tanggal_daftar" value="{{ old('tanggal_daftar', date('Y-m-d')) }}" required
                    style="width: 100%; padding: 11px; border: 1px solid #cbd5e1; border-radius: 6px;">
            </div>

            <div style="margin-bottom: 24px;">
                <label for="status_anggota" style="display: block; margin-bottom: 7px; font-weight: bold;">Status Anggota</label>
                <select id="status_anggota" name="status_anggota" required
                    style="width: 100%; padding: 11px; border: 1px solid #cbd5e1; border-radius: 6px;">
                    <option value="Aktif" {{ old('status_anggota', 'Aktif') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Tidak Aktif" {{ old('status_anggota') == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>

            <button type="submit" style="background: #16a34a; color: white; padding: 11px 20px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold;">
                Simpan Anggota
            </button>
            <a href="/members" style="display: inline-block; margin-left: 8px; color: #475569; text-decoration: none;">Kembali</a>
        </form>
    </div>

</x-layouts.app>
