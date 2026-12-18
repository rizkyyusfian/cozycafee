@extends('frontend.template')
@section('title','Menu')
@section('isi')
<h1>Menu</h1>
<div class="filters">Harga <a href="?sortMenu=termurah">Terendah</a><a href="?sortMenu=termahal">Tertinggi</a></div>
@include('frontend.menu-list')
@endsection
