<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pemesanan Berhasil</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<div class="container">
    <h1>Pemesanan Berhasil</h1>
    <div class="notif-sukses">
        Terima kasih sudah memesan tiket! Berikut data Anda:
    </div>
    <ul>
        <li>Nama: <b>{{ $tiket->nama }}</b></li>
        <li>Email: {{ $tiket->email }}</li>
        <li>Nomor Telepon: {{ $tiket->nomor_telepon }}</li>
        <li>Nomor Tiket: <b>{{ $tiket->nomor_tiket }}</b> (simpan ini untuk check-in!)</li>
    </ul>
    <a href="/" class="tombol-pesan">Pesan Tiket Lain</a>
</div>
</body>
</html>
