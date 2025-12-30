<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Check-in Berhasil</title>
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
    <h1>Check-in Berhasil</h1>
    <div class="notif-sukses">Selamat datang <b>{{ $tiket->nama }}</b>, tiket anda dengan nomor <b>{{ $tiket->nomor_tiket }}</b> berhasil check-in.</div>
    <a href="{{ route('admin.formulir.checkin') }}" class="tombol-pesan" style="margin-top:22px;">Check-in Tiket Lain</a>
</div>
</body>
</html>
