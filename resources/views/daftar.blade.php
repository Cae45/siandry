@extends('layout')
@section('judul', 'Daftar')
@section('body')
<main class="masuk"><form class="kartu" method="post" action="{{ route('daftar') }}">@csrf
<a class="merek" href="{{ route('home') }}">@include('partials.ikon', ['nama' => 'mesin'])<span>SIANDRY<small>Laundry Bu Elvi Faridah</small></span></a>
<div><h1 style="font-size:32px">Daftar akun</h1><p>Pakai nomor telepon yang kamu berikan ke kasir dan salah satu nomor resi di notamu.</p></div>
@if($errors->any())<p class="salah" role="alert">{{ $errors->first() }}</p>@endif
<label>Nomor telepon<input type="tel" name="no_telepon" value="{{ old('no_telepon') }}" autocomplete="username" required></label>
<label>Nomor resi<input name="no_resi" value="{{ old('no_resi') }}" placeholder="SND-..." maxlength="20" autocomplete="off" required></label>
<label>Password baru (minimal 8 karakter)<input type="password" name="password" minlength="8" maxlength="72" autocomplete="new-password" required></label>
<label>Ulangi password<input type="password" name="password_confirmation" minlength="8" maxlength="72" autocomplete="new-password" required></label>
<button class="tombol">Daftar</button>
<p>Sudah punya akun? <a href="{{ route('masuk') }}">Masuk</a></p></form></main>
@endsection
