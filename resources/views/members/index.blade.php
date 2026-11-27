<x-layouts.app title="Data Anggota">
    @if (session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger" role="alert">
            {{ session('error') }}
        </div>
    @endif

    <a class="btn btn-primary mb-3" href="/members/create" role="button">Tambah Anggota</a>

    <div class="table-responsive">
        <table class="table table-bordered border-primary table-hover data-table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Nama Anggota</th>
                    <th scope="col">Alamat</th>
                    <th scope="col">Nomor Telepon</th>
                    <th scope="col">Email</th>
                    <th scope="col">Tanggal Daftar</th>
                    <th scope="col">Status Anggota</th>
                    <th scope="col" class="text-nowrap">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($members as $member)
                    <tr>
                        <th scope="row">{{ $loop->iteration }}</th>
                        <td>{{ $member->nama_anggota }}</td>
                        <td>{{ $member->alamat }}</td>
                        <td>{{ $member->nomor_telepon }}</td>
                        <td>{{ $member->email }}</td>
                        <td>{{ $member->tanggal_daftar }}</td>
                        <td>{{ $member->status_anggota }}</td>
                        <td class="text-nowrap">
                            <a class="btn btn-info me-1" href="/members/{{ $member->id }}" role="button">Detail</a>
                            <a class="btn btn-warning me-1" href="/members/{{ $member->id }}/edit" role="button">Edit</a>
                            <form method="POST" action="/members/{{ $member->id }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah kamu yakin ingin menghapus anggota ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">Belum ada data anggota.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.app>