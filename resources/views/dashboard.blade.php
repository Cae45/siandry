@extends('admin')
@section('judul', 'Dashboard')
@section('isi')
<div class="bar"><div><h1>Dashboard</h1><p class="antar">Ringkasan laundry hari ini</p></div>
<form><input name="q" type="search" value="{{ request('q') }}" placeholder="Cari resi atau nama" aria-label="Cari resi atau nama">
<select name="status" aria-label="Saring status" onchange="this.form.submit()"><option value="">Semua status</option>@foreach(\App\Models\Pesanan::STATUS as $s)<option @selected(request('status')===$s)>{{ $s }}</option>@endforeach</select></form>
<a class="tombol putih kecil" href="?status=Selesai">@include('partials.ikon', ['nama' => 'lonceng']){{ $siap }} siap diambil</a></div>
<div class="angka">
<div class="kartu"><span class="bulat">@include('partials.ikon', ['nama' => 'kiloan'])</span><div>Masuk hari ini<strong>{{ $masuk }}</strong></div></div>
<div class="kartu"><span class="bulat u">@include('partials.ikon', ['nama' => 'mesin'])</span><div>Sedang diproses<strong>{{ $proses }}</strong></div></div>
<div class="kartu"><span class="bulat k">@include('partials.ikon', ['nama' => 'uang'])</span><div>Pendapatan lunas<strong>Rp{{ number_format($pendapatan,0,',','.') }}</strong></div></div></div>
<div class="dua"><section class="kartu isi"><h2>Pesanan</h2><div class="gulir"><table class="tumpuk"><thead><tr><th>Resi</th><th>Pelanggan</th><th>Status dan pembayaran</th></tr></thead><tbody>
@forelse($pesanan as $p)<tr><td class="resi">{{ $p->no_resi }}</td><td>{{ $p->pelanggan->nama_pelanggan }}<small>{{ $p->ringkasan() }}</small></td><td>
<form class="ubah" method="post" action="{{ route('pesanan.status', $p) }}">@csrf @method('patch')
<select name="status_pesanan" aria-label="Status cucian {{ $p->no_resi }}">@foreach($p::STATUS as $s)<option @selected($p->status_pesanan===$s)>{{ $s }}</option>@endforeach</select>
<select name="status_bayar" aria-label="Status bayar {{ $p->no_resi }}">@foreach(['Belum','Lunas'] as $s)<option @selected($p->status_bayar===$s)>{{ $s }}</option>@endforeach</select>
<button class="tombol kecil">Simpan</button></form></td></tr>@empty<tr><td colspan="3">{{ request('q') || request('status') ? 'Tidak ada pesanan yang cocok.' : 'Belum ada pesanan.' }}</td></tr>@endforelse</tbody></table></div>
@if($pesanan->hasPages())<p class="halaman">@if($pesanan->previousPageUrl())<a href="{{ $pesanan->previousPageUrl() }}">Sebelumnya</a>@endif @if($pesanan->hasMorePages())<a href="{{ $pesanan->nextPageUrl() }}">Berikutnya</a>@endif</p>@endif</section>
<section class="kartu isi"><h2>Terakhir diperbarui</h2>@forelse($terbaru as $t)<div class="baru"><span class="bulat">{{ mb_strtoupper(mb_substr($t->pelanggan->nama_pelanggan,0,1)) }}</span><div>{{ $t->pelanggan->nama_pelanggan }}<small>{{ $t->status_pesanan }}</small></div></div>@empty<p>Belum ada aktivitas.</p>@endforelse</section></div>
@endsection
