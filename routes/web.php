<?php

use Illuminate\Support\Facades\Route;
use App\Models\Book;
use App\Models\Member;
use App\Models\Loan;

Route::get('/', function () {
    $books = Book::all();
    return view('home', compact('books'));
});

Route::get('/books', function () {
    return redirect('/');
});

Route::get('/books/create', function () {
    return view('books.create');
});

Route::post('/books', function (\Illuminate\Http\Request $request) {
    $validated = $request->validate([
        'judul_buku' => 'required|string|max:255',
        'penulis' => 'required|string|max:255',
        'penerbit' => 'required|string|max:255',
        'tahun_terbit' => 'required|integer|min:1900|max:2100',
        'stok' => 'required|integer|min:0',
    ]);

    Book::create($validated);

    return redirect('/');
});

Route::get('/books/{book}/edit', function (Book $book) {
    return view('books.edit', compact('book'));
});

Route::put('/books/{book}', function (\Illuminate\Http\Request $request, Book $book) {
    $validated = $request->validate([
        'judul_buku' => 'required|string|max:255',
        'penulis' => 'required|string|max:255',
        'penerbit' => 'required|string|max:255',
        'tahun_terbit' => 'required|integer|min:1900|max:2100',
        'stok' => 'required|integer|min:0',
    ]);

    $book->update($validated);

    return redirect('/');
});

Route::delete('/books/{book}', function (Book $book) {
    $book->delete();

    return redirect('/');
});

// Tahap 2 UTS: Read data anggota
Route::get('/members', function () {
    $members = Member::all();

    return view('members.index', compact('members'));
});

// Tahap 3 UTS: Create data anggota
Route::get('/members/create', function () {
    return view('members.create');
});

Route::post('/members', function (\Illuminate\Http\Request $request) {
    $validated = $request->validate([
        'nama_anggota' => 'required|string|max:255',
        'alamat' => 'required|string',
        'nomor_telepon' => 'required|string|max:20',
        'email' => 'required|email|max:255|unique:members,email',
        'tanggal_daftar' => 'required|date',
        'status_anggota' => 'required|in:Aktif,Tidak Aktif',
    ]);

    Member::create($validated);

    return redirect('/members');
});

// Tahap 4 UTS: Edit data anggota
Route::get('/members/{member}/edit', function (Member $member) {
    return view('members.edit', compact('member'));
});

Route::put('/members/{member}', function (\Illuminate\Http\Request $request, Member $member) {
    $validated = $request->validate([
        'nama_anggota' => 'required|string|max:255',
        'alamat' => 'required|string',
        'nomor_telepon' => 'required|string|max:20',
        'email' => 'required|email|max:255|unique:members,email,' . $member->id,
        'tanggal_daftar' => 'required|date',
        'status_anggota' => 'required|in:Aktif,Tidak Aktif',
    ]);

    $member->update($validated);

    return redirect('/members');
});

// Tahap 5 UTS: Delete data anggota
Route::delete('/members/{member}', function (Member $member) {
    if ($member->loans()->exists()) {
        return redirect('/members')->with('error', 'Anggota tidak dapat dihapus karena masih memiliki riwayat peminjaman.');
    }

    $member->delete();

    return redirect('/members')->with('success', 'Data anggota berhasil dihapus.');
});

// Tahap 6 UTS: Show detail anggota
Route::get('/members/{member}', function (Member $member) {
    $member->loadCount('loans');

    return view('members.show', compact('member'));
});

// Tahap 7 UTS: Read data peminjaman dengan relasi anggota
Route::get('/loans', function () {
    $loans = Loan::with(['member', 'book'])->get();

    return view('loans.index', compact('loans'));
});

// Tahap 8 UTS: Create peminjaman terhubung dengan anggota
Route::get('/loans/create', function () {
    $members = Member::where('status_anggota', 'Aktif')->orderBy('nama_anggota')->get();
    $books = Book::orderBy('judul_buku')->get();

    return view('loans.create', compact('members', 'books'));
});

Route::post('/loans', function (\Illuminate\Http\Request $request) {
    $validated = $request->validate([
        'member_id' => 'required|exists:members,id',
        'book_id' => 'required|exists:books,id',
        'tanggal_pinjam' => 'required|date',
        'tanggal_jatuh_tempo' => 'required|date|after_or_equal:tanggal_pinjam',
        'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
        'status_peminjaman' => 'required|in:Dipinjam,Dikembalikan,Terlambat',
        'denda' => 'required|numeric|min:0',
        'keterangan' => 'nullable|string',
    ]);

    Loan::create($validated);

    return redirect('/loans');
});

// Tahap 9 UTS: Edit peminjaman dengan pilihan anggota
Route::get('/loans/{loan}/edit', function (Loan $loan) {
    $members = Member::orderBy('nama_anggota')->get();
    $books = Book::orderBy('judul_buku')->get();

    return view('loans.edit', compact('loan', 'members', 'books'));
});

Route::put('/loans/{loan}', function (\Illuminate\Http\Request $request, Loan $loan) {
    $validated = $request->validate([
        'member_id' => 'required|exists:members,id',
        'book_id' => 'required|exists:books,id',
        'tanggal_pinjam' => 'required|date',
        'tanggal_jatuh_tempo' => 'required|date|after_or_equal:tanggal_pinjam',
        'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
        'status_peminjaman' => 'required|in:Dipinjam,Dikembalikan,Terlambat',
        'denda' => 'required|numeric|min:0',
        'keterangan' => 'nullable|string',
    ]);

    $loan->update($validated);

    return redirect('/loans');
});

// Tahap 10 UTS: Delete data peminjaman
Route::delete('/loans/{loan}', function (Loan $loan) {
    $loan->delete();

    return redirect('/loans')->with('success', 'Data peminjaman berhasil dihapus.');
});

// Tahap 11 UTS: Show detail peminjaman
Route::get('/loans/{loan}', function (Loan $loan) {
    $loan->load(['member', 'book']);

    return view('loans.show', compact('loan'));
});

// Melengkapi persyaratan UTS: Show detail buku dari Tugas 1
Route::get('/books/{book}', function (Book $book) {
    return view('books.show', compact('book'));
});
