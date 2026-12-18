@extends('frontend.template')
@section('title','Pilihan kedai')
@section('isi')
<h1>Pilihan kedai</h1>
<section>
    <h2><a href="/menuDetail">Menu →</a></h2>
    @include('frontend.menu-list')
</section>
<section>
    <h2><a href="/eventDetail">Acara →</a></h2>
    @include('frontend.event-list')
</section>
<section>
    <h2><a href="/announcementDetail">Pengumuman →</a></h2>
    @include('frontend.announcement-list')
</section>

@endsection
