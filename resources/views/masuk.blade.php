@extends('layout')
@section('judul', 'Masuk')
@section('body')
<main class="masuk"><form class="kartu" method="post" action="{{ route('masuk') }}">@csrf
<a class="merek" href="{{ route('home') }}">@include('partials.ikon', ['nama' => 'mesin'])<span>SIANDRY<small>Laundry Bu Elvi Faridah</small></span></a>
<h1 style="font-size:32px">Masuk</h1>
@if($errors->any())<p class="salah" role="alert">{{ $errors->first() }}</p>@endif
<label>Nomor telepon<input type="tel" name="no_telepon" value="{{ old('no_telepon') }}" autocomplete="username" required></label>
<label>Password<input type="password" name="password" autocomplete="current-password" required></label>
<button class="tombol">Masuk</button>
<p>Belum punya akun? <a href="{{ route('daftar') }}">Daftar dengan nomor resi</a></p>
<p><a href="{{ route('home') }}">Kembali ke beranda</a></p></form></main>
@endsection
