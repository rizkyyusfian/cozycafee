<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Pengelolaan · Cozy Cafe</title>
    <link rel="stylesheet" href="/cafe/jquery.dataTables.min.css">
    <link rel="stylesheet" href="/cafe/admin.css">
</head>
<body>
<header>
    <a class="brand" href="/"><img src="/cafe/logo-cafee.png" width="44" height="44" alt="">Cozy Cafe</a>
    @if(session('loginadmin'))
        <span>{{ session('namaowner') }} · <a href="/logout">Keluar</a></span>
    @endif
</header>
@if(session('loginadmin'))
<nav aria-label="Pengelolaan">
    @foreach(['admin' => 'Dasbor', 'history' => 'Riwayat', 'menuCafe' => 'Menu', 'event' => 'Acara', 'announcement' => 'Pengumuman'] as $path => $label)
        <a href="/{{ $path }}" @if(request()->is($path)) aria-current="page" @endif>{{ $label }}</a>
    @endforeach
    @if(session('role') === 'superadmin')
        <a href="/createUser">Akun</a>
    @endif
</nav>
@endif
<main>
    @if(session('stsbarang') == 1)
        <p role="alert">Menu ini sudah terpakai dalam penjualan dan tidak bisa dihapus.</p>
    @endif
    @yield('konten')
</main>
<script src="/cafe/jquery.min.js"></script>
<script src="/cafe/jquery.dataTables.min.js"></script>
<script>
    if (!location.search) {
        $('#table-1').DataTable({language: {search: 'Cari', emptyTable: 'Belum ada data',
            lengthMenu: 'Tampilkan _MENU_ baris', info: '_START_–_END_ dari _TOTAL_',
            infoEmpty: '0 entri', paginate: {previous: 'Kembali', next: 'Lanjut'}}});
    }
    document.addEventListener('submit', event => {
        if (event.target.action.includes('/hps') && !confirm('Hapus data ini?')) event.preventDefault();
    });
</script>
</body>
</html>
