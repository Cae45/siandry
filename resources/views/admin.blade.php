@extends('layout')
@section('body')
<div class="admin"><nav class="sisi" aria-label="Menu admin">
<a class="merek" href="{{ route('home') }}">@include('partials.ikon', ['nama' => 'mesin'])<span>SIANDRY<small>Panel admin</small></span></a>
@foreach(['dashboard' => ['Dashboard', 'beranda'], 'pesanan.baru' => ['Pesanan Baru', 'tambah'], 'layanan' => ['Layanan & Harga', 'label'], 'laporan' => ['Laporan', 'laporan']] as $rute => [$teks, $ikon])
<a href="{{ route($rute) }}" @if(request()->routeIs($rute)) class="aktif" aria-current="page" @endif>@include('partials.ikon', ['nama' => $ikon]){{ $teks }}</a>
@endforeach
<form method="post" action="{{ route('logout') }}">@csrf<button>@include('partials.ikon', ['nama' => 'keluar'])Keluar</button></form></nav>
<main class="utama">@if(session('ok'))<div class="pesan" role="status">{{ session('ok') }}</div>@endif
@if($errors->any())<div class="pesan salah" role="alert">{{ $errors->first() }}</div>@endif
@yield('isi')</main></div>
@endsection
