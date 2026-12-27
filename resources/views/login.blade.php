@extends('layout')
@section('judul', 'Masuk Admin')
@section('body')
<main class="masuk"><form class="kartu" method="post" action="{{ route('login') }}">@csrf
<a class="merek" href="{{ route('home') }}">@include('partials.ikon', ['nama' => 'mesin'])<span>SIANDRY<small>Laundry Bu Elvi Faridah</small></span></a>
<h1 style="font-size:32px">Masuk Admin</h1>
@if($errors->any())<p class="salah" role="alert">{{ $errors->first() }}</p>@endif
<label>Email<input type="email" name="email" value="{{ old('email') }}" autocomplete="username" required></label>
<label>Password<input type="password" name="password" autocomplete="current-password" required></label>
<button class="tombol">Masuk</button><a href="{{ route('home') }}">Kembali ke halaman pelanggan</a></form></main>
@endsection
