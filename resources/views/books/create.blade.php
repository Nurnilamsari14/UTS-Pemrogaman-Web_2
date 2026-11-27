
<x-layouts.app title="Tambah Buku">

    <h2>Form Tambah Buku</h2>

    <form action="/books" method="POST">

        @csrf

        <div class="mb-3">
            <label class="form-label">Judul Buku</label>
            <input class="form-control" type="text" name="judul_buku"
                value="{{ old('judul_buku') }}">
            @error('judul_buku')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Penulis</label>
            <input class="form-control" type="text" name="penulis"
                value="{{ old('penulis') }}">
            @error('penulis')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Penerbit</label>
            <input class="form-control" type="text" name="penerbit"
                value="{{ old('penerbit') }}">
            @error('penerbit')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Tahun Terbit</label>
            <input class="form-control" type="number" name="tahun_terbit"
                value="{{ old('tahun_terbit') }}">
            @error('tahun_terbit')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Stok</label>
            <input class="form-control" type="number" name="stok"
                value="{{ old('stok') }}">
            @error('stok')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">
            Simpan Buku
        </button>

        <a class="btn btn-warning" href="/">
            Kembali
        </a>

    </form>

</x-layouts.app>
