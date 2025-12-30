<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pemesanan Tiket Konser</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<div class="container">
    <h1>Pemesanan Tiket Konser</h1>
    @if ($errors->any())
        <div class="form-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('proses.pemesanan') }}" method="POST">
        @csrf
        <label>Nama</label>
        <input type="text" name="nama" required value="{{ old('nama') }}">
        <label>Email</label>
        <input type="email" name="email" required value="{{ old('email') }}">
        <label>Nomor Telepon</label>
        <input type="text" name="nomor_telepon" required value="{{ old('nomor_telepon') }}">
        <button type="submit">Pesan Tiket</button>
    </form>
</div>
</body>
</html>
