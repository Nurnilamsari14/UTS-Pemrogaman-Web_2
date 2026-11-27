<?php

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;

test('member can be created updated shown and deleted', function () {
    $data = [
        'nama_anggota' => 'Anggota Uji',
        'alamat' => 'Jalan Pengujian Nomor 1',
        'nomor_telepon' => '081234567890',
        'email' => 'anggota.uji@example.com',
        'tanggal_daftar' => '2026-11-27',
        'status_anggota' => 'Aktif',
    ];

    $this->post('/members', $data)->assertRedirect('/members');
    $member = Member::where('email', $data['email'])->firstOrFail();
    $this->get('/members/'.$member->id)->assertOk()->assertSee('Anggota Uji');
    $data['nama_anggota'] = 'Anggota Uji Diperbarui';
    $this->put('/members/'.$member->id, $data)->assertRedirect('/members');
    $this->assertDatabaseHas('members', ['id' => $member->id, 'nama_anggota' => 'Anggota Uji Diperbarui']);
    $this->delete('/members/'.$member->id)->assertRedirect('/members');
    $this->assertDatabaseMissing('members', ['id' => $member->id]);
});

test('loan can be created updated shown and deleted with member and book relations', function () {
    $member = Member::factory()->create(['status_anggota' => 'Aktif']);
    $book = Book::factory()->create();
    $data = [
        'member_id' => $member->id,
        'book_id' => $book->id,
        'tanggal_pinjam' => '2026-11-27',
        'tanggal_jatuh_tempo' => '2026-12-04',
        'tanggal_kembali' => null,
        'status_peminjaman' => 'Dipinjam',
        'denda' => 0,
        'keterangan' => 'Peminjaman untuk pengujian',
    ];

    $this->post('/loans', $data)->assertRedirect('/loans');
    $loan = Loan::where('member_id', $member->id)->firstOrFail();
    $this->get('/loans/'.$loan->id)->assertOk()->assertSee($member->nama_anggota)->assertSee($book->judul_buku);
    $data['status_peminjaman'] = 'Dikembalikan';
    $data['tanggal_kembali'] = '2026-12-02';
    $this->put('/loans/'.$loan->id, $data)->assertRedirect('/loans');
    $this->assertDatabaseHas('loans', ['id' => $loan->id, 'status_peminjaman' => 'Dikembalikan']);
    $this->delete('/loans/'.$loan->id)->assertRedirect('/loans');
    $this->assertDatabaseMissing('loans', ['id' => $loan->id]);
});

test('book detail page displays the book data', function () {
    $book = Book::factory()->create(['judul_buku' => 'Buku Uji Detail']);
    $this->get('/books/'.$book->id)->assertOk()->assertSee('Buku Uji Detail');
});
