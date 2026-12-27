@extends('admin')
@section('judul', 'Laporan')
@section('isi')
<div class="bar"><div><h1>Laporan</h1><p class="antar">Pesanan berstatus Selesai dan Diambil</p></div></div>
<section class="kartu isi"><div class="gulir"><table class="lebar"><thead><tr><th>Resi</th><th>Tanggal</th><th>Pelanggan</th><th>Layanan</th><th>Bayar</th><th class="nomor">Total</th></tr></thead><tbody>
@forelse($pesanan as $p)<tr><td class="resi">{{ $p->no_resi }}</td><td>{{ $p->tanggal_masuk->format('d/m/Y') }}</td><td>{{ $p->pelanggan->nama_pelanggan }}</td><td>{{ $p->ringkasan() }}</td><td><span class="lencana {{ $p->status_bayar === 'Lunas' ? '' : 'belum' }}">{{ $p->status_bayar }}</span></td><td class="nomor">Rp{{ number_format($p->total_biaya,0,',','.') }}</td></tr>
@empty<tr><td colspan="6">Belum ada pesanan yang selesai.</td></tr>@endforelse</tbody></table></div>
<p class="total"><span>Total</span><span>Rp{{ number_format($pesanan->sum('total_biaya'),0,',','.') }}</span></p></section>
@endsection
