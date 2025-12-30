<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pemesanan Tiket</title>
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
    <h1>Edit Data Pemesanan</h1>
    @if ($errors->any())
        <div class="form-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ url('/admin/edit-pemesanan/'.$pesanan->id) }}" method="POST">
        @csrf
        @method('PUT')
        <label>Nama:</label><br>
        <input type="text" name="nama" value="{{ old('nama', $pesanan->nama) }}" required><br><br>
        <label>Email:</label><br>
        <input type="email" name="email" value="{{ old('email', $pesanan->email) }}" required><br><br>
        <label>Nomor Telepon:</label><br>
        <input type="text" name="nomor_telepon" value="{{ old('nomor_telepon', $pesanan->nomor_telepon) }}" required><br><br>
        <button type="submit">Simpan</button>
        <a href="{{ url('/admin/daftar-pemesan') }}" class="tombol-pesan" style="background:#bbb;color:#222;text-align:center;">Batal</a>
    </form>
</div>
</body>
</html>

