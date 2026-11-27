<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Sistem Pendataan Buku Perpustakaan' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-danger navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="/">UNITAMA</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                <div class="navbar-nav ms-auto">
                    <a class="nav-link" href="/">Data Buku</a>
                    <a class="nav-link" href="/members">Data Anggota</a>
                    <a class="nav-link" href="/loans">Data Peminjaman</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="bg-primary py-5 text-center text-white">
        <h1 class="fw-bold">{{ $title ?? 'Sistem Pendataan Buku Perpustakaan' }}</h1>
    </div>

    <div class="container my-5">
        {{ $slot }}
    </div>
</body>
</html>