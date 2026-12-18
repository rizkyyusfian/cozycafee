<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · Cozy Cafe</title>
    <link rel="icon" href="{{ asset('cafe/logo-cafee.png') }}">
    <style>
        *{box-sizing:border-box}
        body{margin:auto;max-width:1190px;padding:0 5vw 48px;background:#fbf6ea;color:#392a21;font:17px/1.5 system-ui,sans-serif}
        h1,h2,h3,.brand{font-family:Georgia,serif;line-height:1.1;margin:.4em 0;text-wrap:balance}
        h1{font-size:clamp(38px,6vw,78px)}
        h2{font-size:34px}
        h3{font-size:27px}
        p{margin:.5em 0}
        a{color:#853c20;text-underline-offset:5px}
        a:hover,a:focus-visible{color:#2e4731}
        nav,header,.filters,.brand{display:flex;align-items:center;gap:clamp(12px,3vw,32px);flex-wrap:wrap}
        header{justify-content:space-between;border-bottom:1px solid #c1ae90;padding:16px 0}
        .brand{font-size:27px;text-decoration:none;gap:10px;color:inherit}
        .brand img{object-fit:contain}
        nav a,.filters a{font-size:16px;padding:8px 0}
        section{padding:24px 0;border-bottom:1px solid #c1ae90}
        article{display:flex;gap:clamp(16px,4vw,50px);align-items:center;margin-top:20px;overflow-wrap:anywhere}
        article img{width:min(43%,350px);height:auto;aspect-ratio:1.4;object-fit:cover;border-radius:4px}
        .price{font-size:23px;color:#84522e;font-weight:600}
        footer{margin-top:32px}
        @media(max-width:560px){header{gap:6px}article{display:block}article img{width:100%;aspect-ratio:1.9}nav a{font-size:15px}}
    </style>
</head>
<body>
    <header>
        <a class="brand" href="/"><img src="{{ asset('cafe/logo-cafee.png') }}" width="52" height="52" alt="">Cozy Cafe</a>
        <nav aria-label="Utama">
            <a href="/menuDetail">Menu</a>
            <a href="/eventDetail">Acara</a>
            <a href="/announcementDetail">Pengumuman</a>
        </nav>
    </header>
    <main>@yield('isi')</main>
    <footer>Cozy Cafe · Menu simulasi</footer>
</body>
</html>
