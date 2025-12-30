<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<div class="container">
    <h1>Login Admin</h1>
    @if(session('status'))
        <div class="notif-sukses">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="form-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('proses.login') }}" method="POST">
        @csrf
        <label>Email</label>
        <input type="email" name="email" required value="{{ old('email') }}">
        <label>Password</label>
        <input type="password" name="password" required>
        <button type="submit">Login</button>
    </form>
    <a href="/" style="display:block;text-align:center;margin-top:16px;color:#666;text-decoration:none;font-size:14px;">Kembali ke Halaman Utama</a>
</div>
</body>
</html>

