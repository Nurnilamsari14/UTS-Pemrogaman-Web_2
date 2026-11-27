<x-layouts.app title="Daftar Anggota Perpustakaan">

    <div style="background: white; padding: 30px; border-radius: 12px; margin-top: 30px;">

        <div style="margin-bottom: 20px;">
            <h2 style="color: #1e40af; margin-bottom: 8px;">Daftar Anggota Perpustakaan</h2>
            <p style="color: #64748b;">Berikut adalah seluruh data anggota yang terdaftar di perpustakaan.</p>
        </div>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; background: white;">
                <thead>
                    <tr style="background: #2563eb; color: white;">
                        <th style="padding: 12px; border: 1px solid #ddd;">No</th>
                        <th style="padding: 12px; border: 1px solid #ddd;">Nama Anggota</th>
                        <th style="padding: 12px; border: 1px solid #ddd;">Alamat</th>
                        <th style="padding: 12px; border: 1px solid #ddd;">Nomor Telepon</th>
                        <th style="padding: 12px; border: 1px solid #ddd;">Email</th>
                        <th style="padding: 12px; border: 1px solid #ddd;">Tanggal Daftar</th>
                        <th style="padding: 12px; border: 1px solid #ddd;">Status Anggota</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($members as $member)
                        <tr>
                            <td style="padding: 10px; border: 1px solid #ddd; text-align: center;">
                                {{ $loop->iteration }}
                            </td>
                            <td style="padding: 10px; border: 1px solid #ddd;">
                                {{ $member->nama_anggota }}
                            </td>
                            <td style="padding: 10px; border: 1px solid #ddd;">
                                {{ $member->alamat }}
                            </td>
                            <td style="padding: 10px; border: 1px solid #ddd;">
                                {{ $member->nomor_telepon }}
                            </td>
                            <td style="padding: 10px; border: 1px solid #ddd;">
                                {{ $member->email }}
                            </td>
                            <td style="padding: 10px; border: 1px solid #ddd; text-align: center;">
                                {{ $member->tanggal_daftar }}
                            </td>
                            <td style="padding: 10px; border: 1px solid #ddd; text-align: center;">
                                {{ $member->status_anggota }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="padding: 15px; text-align: center;">
                                Belum ada data anggota.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</x-layouts.app>
