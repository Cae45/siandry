@extends('layout')
@section('judul', 'Akun Saya')
@section('body')
@include('partials.kepala')
<main class="wadah akun">
<div class="bar"><div><h1>Halo, {{ $pelanggan->nama_pelanggan }}</h1><p class="antar">{{ $pelanggan->no_telepon }}</p></div>
<form method="post" action="{{ route('keluar') }}">@csrf<button class="tombol putih kecil">Keluar</button></form></div>
<h2>Pesanan berjalan</h2>
@forelse($aktif as $p)<section class="kartu hasil">@include('partials.kartu-pesanan', ['p' => $p])</section>
@empty<p class="antar">Tidak ada pesanan yang sedang berjalan.</p>@endforelse
<h2>Riwayat</h2>
@if($riwayat->isEmpty())<p class="antar">Pesanan yang sudah diambil akan muncul di sini.</p>
@else<ul class="riwayat">@foreach($riwayat as $p)<li><div><b>{{ $p->no_resi }}</b><small>{{ $p->ringkasan() }}</small></div><div class="nomor"><b>Rp{{ number_format($p->total_biaya,0,',','.') }}</b><small>{{ $p->tanggal_masuk->format('d/m/Y') }}</small></div></li>@endforeach</ul>@endif
</main>
@include('partials.kaki')
@endsection
