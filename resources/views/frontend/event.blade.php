@extends('frontend.template')
@section('title','Acara')
@section('isi')
<h1>Acara</h1>
<div class="filters"><a href="/eventDetail">Semua</a><a href="?sortEvent=nobar">Nobar</a><a href="?sortEvent=liveMusic">Live music</a><a href="?sortEvent=esport">Esport</a></div>
@include('frontend.event-list')
@endsection
