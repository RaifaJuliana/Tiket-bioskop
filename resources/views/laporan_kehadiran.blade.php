<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kehadiran</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<div class="header-nav">

    <a href="/admin/daftar-pemesan">Daftar Pemesan</a>
    <a href="/admin/checkin">Check-in</a>
    <a href="/admin/laporan">Laporan</a>
    <a href="/admin/logout" style="background:#e53935;color:#fff;">Logout</a>
</div>
<div class="container">
    <h1>Laporan Kehadiran Tiket Konser</h1>
    <h2>Sudah Check-in</h2>
    <ul>
        @forelse($sudah as $tiket)
            <li>{{ $tiket->nama }} ({{ $tiket->nomor_tiket }})</li>
        @empty
            <li>Tidak ada pengunjung yang sudah check-in.</li>
        @endforelse
    </ul>
    <h2>Belum Check-in</h2>
    <ul>
        @forelse($belum as $tiket)
            <li>{{ $tiket->nama }} ({{ $tiket->nomor_tiket }})</li>
        @empty
            <li>Semua sudah check-in.</li>
        @endforelse
    </ul>
</div>
</body>
</html>
