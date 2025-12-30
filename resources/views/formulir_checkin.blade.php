<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Formulir Check-in Tiket</title>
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
    <h1>Check-in Tiket Konser</h1>
    @if($errors->any())
        <div class="form-error">{{$errors->first()}}</div>
    @endif
    <form action="{{ route('admin.proses.checkin') }}" method="POST">
        @csrf
        <label>Nomor Tiket</label>
        <input type="text" name="nomor_tiket" required>
        <button type="submit">Check-in</button>
    </form>
</div>
</body>
</html>
