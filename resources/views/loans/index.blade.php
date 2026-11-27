<x-layouts.app title="Data Peminjaman">
    @if (session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <a class="btn btn-primary mb-3" href="/loans/create" role="button">Tambah Peminjaman</a>

    <div class="table-responsive">
        <table class="table table-bordered border-primary table-hover data-table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Nama Anggota</th>
                    <th scope="col">Judul Buku</th>
                    <th scope="col">Tanggal Pinjam</th>
                    <th scope="col">Jatuh Tempo</th>
                    <th scope="col">Tanggal Kembali</th>
                    <th scope="col">Status</th>
                    <th scope="col">Denda</th>
                    <th scope="col" class="text-nowrap">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($loans as $loan)
                    <tr>
                        <th scope="row">{{ $loop->iteration }}</th>
                        <td>{{ $loan->member->nama_anggota }}</td>
                        <td>{{ $loan->book ? $loan->book->judul_buku : 'Buku sudah tidak tersedia' }}</td>
                        <td>{{ $loan->tanggal_pinjam }}</td>
                        <td>{{ $loan->tanggal_jatuh_tempo }}</td>
                        <td>{{ $loan->tanggal_kembali ?? '-' }}</td>
                        <td>{{ $loan->status_peminjaman }}</td>
                        <td>Rp {{ number_format($loan->denda, 0, ',', '.') }}</td>
                        <td class="text-nowrap">
                            <a class="btn btn-info me-1" href="/loans/{{ $loan->id }}" role="button">Detail</a>
                            <a class="btn btn-warning me-1" href="/loans/{{ $loan->id }}/edit" role="button">Edit</a>
                            <form method="POST" action="/loans/{{ $loan->id }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Hapus data peminjaman ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center">Belum ada data peminjaman.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.app>