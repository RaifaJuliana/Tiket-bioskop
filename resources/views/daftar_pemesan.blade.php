<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="stylesheet" href="/css/style.css">
    <meta charset="UTF-8">
    <title>Daftar Pemesan Tiket</title>
</head>
<body>
<div class="header-nav">

    <a href="/admin/daftar-pemesan">Daftar Pemesan</a>
    <a href="/admin/checkin">Check-in</a>
    <a href="/admin/laporan">Laporan</a>
    <a href="/admin/logout" style="background:#e53935;color:#fff;">Logout</a>
</div>
<div class="container">
    <h1>Daftar Pemesan Tiket Konser</h1>
    @if(session('status'))<div class="notif-sukses">{{ session('status') }}</div>@endif
    <div style="overflow-x:auto;">
    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Nomor Telepon</th>
            <th>Nomor Tiket</th>
            <th>Status Check-in</th>
            <th>Aksi</th>
        </tr>
        @foreach($tiket as $i => $pesanan)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $pesanan->nama }}</td>
            <td>{{ $pesanan->email }}</td>
            <td>{{ $pesanan->nomor_telepon }}</td>
            <td>{{ $pesanan->nomor_tiket }}</td>
            <td>{{ $pesanan->sudah_checkin ? 'Sudah' : 'Belum' }}</td>
            <td style="min-width:74px">
                <a href="{{ url('/admin/edit-pemesanan/'.$pesanan->id) }}" style="background:#a8db34;margin-bottom:6px;display:inline-block;color:#212;padding:4px 16px;text-decoration:none;border-radius:4px;font-size:13px;">Edit</a>
                <form action="{{ route('admin.hapus.pemesanan', $pesanan->id) }}" method="POST" style="display:inline-block">@csrf @method('DELETE')<button style="background:#e53935; color:#fff;font-size:13px;min-width:48px;">Hapus</button></form>
            </td>
        </tr>
        @endforeach
    </table>
    </div>
</div>
</body>
</html>
