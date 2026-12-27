@extends('layout')
@section('body')
@php($daftar = \App\Models\Layanan::all())
@include('partials.kepala')
<main>
<section class="hero"><div class="wadah">
<div><span class="sapa">Halo, selamat datang!</span>
<h1>Cucian bersih, statusnya jelas.</h1>
<p class="ket">Titip cucian di Laundry Bu Elvi Faridah, lalu pantau prosesnya dari HP. Cukup pakai nomor resi, tanpa perlu akun.</p>
<form class="lacak" action="{{ route('lacak') }}#hasil"><input name="resi" aria-label="Nomor resi" placeholder="Nomor resi (SND-...)" value="{{ $resi ?? '' }}" maxlength="20" autocomplete="off" required><button class="tombol">Lacak Cucian</button></form>
@error('resi')<p class="bantu" role="alert"><b>{{ $message }}</b></p>@else<p class="bantu">Nomor resi tertera di nota cucianmu.</p>@enderror</div>
<div class="gambar">@include('partials.ilustrasi')</div></div>
<svg class="ombak" viewBox="0 0 1440 90" preserveAspectRatio="none" aria-hidden="true"><path fill="#7fc4c6" d="M0 40Q360-20 760 60T1440 50V90H0z"/><path fill="#fff" d="M0 80Q520 70 860 34T1440 24V90H0z"/></svg>
</section>
<div class="pita" aria-hidden="true"><div>@for($i = 0; $i < 6; $i++)@foreach($daftar as $l)<span>{{ $l->nama_layanan }}<svg class="ikon" viewBox="0 0 24 24"><path d="m12 3 2.7 5.8 6.3.7-4.7 4.3 1.3 6.2-5.6-3.2L6.4 20l1.3-6.2L3 9.5l6.3-.7z"/></svg></span>@endforeach @endfor</div></div>

@isset($resi)
<section class="wadah" id="hasil"><div class="kartu hasil">
@if($hasil)
@include('partials.kartu-pesanan', ['p' => $hasil])
@else<h2>Resi tidak ditemukan</h2><p style="margin-top:10px">Kami tidak menemukan <b>{{ $resi }}</b>. Periksa kembali nomor di nota, lalu coba lagi.</p>@endif
</div></section>
@endisset

<section class="bagian wadah tiga">
<div class="unggul"><span class="bulat">@include('partials.ikon', ['nama' => 'cari'])</span><div><h3>Lacak sendiri</h3><p>Lihat tahap cucianmu kapan saja tanpa menelepon.</p></div></div>
<div class="unggul"><span class="bulat k">@include('partials.ikon', ['nama' => 'label'])</span><div><h3>Harga terbuka</h3><p>Tarif tiap layanan tertera di halaman ini.</p></div></div>
<div class="unggul"><span class="bulat u">@include('partials.ikon', ['nama' => 'nota'])</span><div><h3>Tercatat rapi</h3><p>Setiap pesanan punya nomor resi sendiri.</p></div></div>
</section>

<section class="bagian wadah" id="layanan"><h2>Layanan dan harga</h2><p class="antar">Total biaya dihitung dari berat, jumlah, atau luas cucian yang dicatat admin.</p>
<div class="kartu"><div class="atas"><span class="kotak">@include('partials.ikon', ['nama' => 'mesin'])</span><div><h3>Daftar tarif</h3><p>Harga mengikuti satuan tiap layanan</p></div></div>
<ul class="harga">@forelse($daftar as $l)
@php($ikon = collect(['karpet', 'setrika', 'satuan'])->first(fn ($k) => str_contains(strtolower($l->nama_layanan), $k), 'kiloan'))
<li><span class="bulat">@include('partials.ikon', ['nama' => $ikon])</span><div><b>{{ $l->nama_layanan }}</b><small>{{ $l->deskripsi }}</small></div><span class="rp">Rp{{ number_format($l->harga_satuan,0,',','.') }}<small>/{{ $l->satuan }}</small></span></li>
@empty<li>Daftar layanan belum diisi.</li>@endforelse</ul></div></section>

<section class="bagian wadah" id="cara"><div class="panel"><h2>Dari titip sampai ambil</h2>
<ol class="langkah"><li><span class="no">1</span><h3>Serahkan cucian</h3><p>Admin menimbang atau menghitung cucian, lalu mencatat pesananmu.</p></li>
<li><span class="no">2</span><h3>Simpan nomor resi</h3><p>Kamu menerima kode SND untuk melacak pesanan.</p></li>
<li><span class="no">3</span><h3>Pantau, lalu ambil</h3><p>Datang saat statusnya sudah Selesai.</p></li></ol></div></section>

<section class="bagian wadah tanya" id="tanya"><div><h2>Pertanyaan yang sering muncul</h2></div><div>
<details open><summary>Di mana saya menemukan nomor resi?</summary><p>Di nota yang kamu terima saat menyerahkan cucian. Formatnya SND- diikuti 8 huruf atau angka.</p></details>
<details><summary>Apakah saya harus membuat akun?</summary><p>Tidak wajib. Satu pesanan bisa dilacak hanya dengan nomor resi. Dengan akun, kamu bisa melihat semua pesanan dan riwayatnya sekaligus.</p></details>
<details><summary>Apa arti setiap status?</summary><p>Urutannya Diterima, Dicuci, Disetrika, Selesai (siap diambil), lalu Diambil.</p></details>
<details><summary>Bisa bayar lewat situs ini?</summary><p>Belum bisa. Situs ini hanya menampilkan apakah pesananmu sudah lunas.</p></details>
</div></section>
</main>
@include('partials.kaki')
@endsection
