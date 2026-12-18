@extends('admin.template')
@section('konten')
<form class="card login" action="/postlogin" method="post">
    @csrf
    <h1>Masuk ke kedai</h1>
    @if(session('stslogin') == 1)
        <p role="alert">Nama pengguna atau kata sandi tidak sesuai.</p>
    @elseif(session('stslogin') == 2)
        <p role="status">Anda sudah keluar.</p>
    @endif
    <label>Nama pengguna<input name="username" autocomplete="username" required></label>
    <label>Kata sandi<input name="password" type="password" autocomplete="current-password" required></label>
    <label>Bagian<select name="kategori"><option value="owner">Pemilik</option><option value="kasir">Kasir</option></select></label>
    <button>Masuk</button>
</form>
@endsection
