@extends('admin')
@section('judul', 'Pesanan Baru')
@section('isi')
<div class="bar"><div><h1>Pesanan Baru</h1><p class="antar">Nomor resi dibuat otomatis setelah pesanan disimpan.</p></div></div>
<form class="kartu isi formulir" method="post" action="{{ route('pesanan.simpan') }}">@csrf
<label>Nama pelanggan<input name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" maxlength="100" required></label>
<label>No. telepon<input type="tel" name="no_telepon" value="{{ old('no_telepon') }}" maxlength="20" required></label>
<label class="penuh">Alamat<input name="alamat" value="{{ old('alamat') }}" maxlength="255" required></label>
<fieldset class="penuh"><legend>Layanan</legend><div id="baris">
@foreach(old('detail', [[]]) as $i => $d)@include('partials.baris-layanan', ['i' => $i, 'd' => $d])@endforeach</div>
<button type="button" class="tombol putih kecil" id="tambah">Tambah layanan</button></fieldset>
<label>Estimasi selesai<input type="date" name="estimasi_selesai" value="{{ old('estimasi_selesai') }}" min="{{ today()->toDateString() }}" required></label>
<div class="penuh"><button class="tombol">Simpan Pesanan</button></div></form>
<template id="pola">@include('partials.baris-layanan', ['i' => '__i__', 'd' => []])</template>
<script>
(() => {
    const baris = document.getElementById('baris'), pola = document.getElementById('pola').innerHTML;
    let i = Math.max(-1, ...[...baris.querySelectorAll('select')].map(s => parseInt(s.name.slice(7)))) + 1;
    const rapikan = () => baris.querySelectorAll('.hapus').forEach(b => b.hidden = baris.children.length < 2);
    document.getElementById('tambah').onclick = () => {
        baris.insertAdjacentHTML('beforeend', pola.replaceAll('__i__', i++));
        rapikan();
        baris.lastElementChild.querySelector('select').focus();
    };
    baris.onclick = e => { const b = e.target.closest('.hapus'); if (b) { b.parentElement.remove(); rapikan(); } };
    rapikan();
})();
</script>
@endsection
