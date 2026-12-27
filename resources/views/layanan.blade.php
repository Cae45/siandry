@extends('admin')
@section('judul', 'Layanan & Harga')
@section('isi')
<div class="bar"><div><h1>Layanan &amp; Harga</h1><p class="antar">Perubahan harga berlaku untuk pesanan berikutnya.</p></div></div>
@foreach($layanan->concat([new \App\Models\Layanan]) as $l)
<form class="kartu atur {{ $l->exists ? '' : 'tambah' }}" method="post" action="{{ route('layanan.simpan', $l->id_layanan) }}">@csrf
<label>{{ $l->exists ? 'Nama' : 'Layanan baru' }}<input name="nama_layanan" value="{{ $l->nama_layanan }}" maxlength="100" required></label>
<label>Deskripsi<input name="deskripsi" value="{{ $l->deskripsi }}" maxlength="255" required></label>
<label>Satuan<select name="satuan" required>@foreach($l::SATUAN as $s)<option @selected($l->satuan === $s)>{{ $s }}</option>@endforeach</select></label>
<label>Harga (Rp)<input type="number" name="harga_satuan" value="{{ $l->exists ? (float) $l->harga_satuan : '' }}" min="0" step="any" required></label>
<button class="tombol kecil {{ $l->exists ? 'putih' : '' }}">{{ $l->exists ? 'Ubah' : 'Tambah' }}</button></form>
@endforeach
@endsection
