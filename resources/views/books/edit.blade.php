
<x-layouts.app title="Edit Buku">

    <h2>Form Edit Buku</h2>

    <form action="/books/{{ $book->id }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Judul Buku</label>
            <input class="form-control" type="text" name="judul_buku"
                value="{{ old('judul_buku', $book->judul_buku) }}">
            @error('judul_buku')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Penulis</label>
            <input class="form-control" type="text" name="penulis"
                value="{{ old('penulis', $book->penulis) }}">
            @error('penulis')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Penerbit</label>
            <input class="form-control" type="text" name="penerbit"
                value="{{ old('penerbit', $book->penerbit) }}">
            @error('penerbit')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Tahun Terbit</label>
            <input class="form-control" type="number" name="tahun_terbit"
                value="{{ old('tahun_terbit', $book->tahun_terbit) }}">
            @error('tahun_terbit')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Stok</label>
            <input class="form-control" type="number" name="stok"
                value="{{ old('stok', $book->stok) }}">
            @error('stok')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">
            Simpan Perubahan
        </button>

        <a class="btn btn-warning" href="/">
            Kembali
        </a>

    </form>

</x-layouts.app>
