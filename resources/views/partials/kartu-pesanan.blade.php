@php($posisi = array_search($p->status_pesanan, $p::STATUS))
<div class="judul"><h2>{{ $p->no_resi }}</h2><span class="lencana {{ $p->status_bayar === 'Lunas' ? '' : 'belum' }}">{{ $p->status_bayar === 'Lunas' ? 'Sudah lunas' : 'Belum dibayar' }}</span></div>
<ol class="tahap">@foreach($p::STATUS as $i => $s)<li class="{{ $i < $posisi ? 'lewat' : ($i === $posisi ? 'kini' : '') }}" @if($i === $posisi) aria-current="step" @endif><i>{{ $i < $posisi ? '✓' : $i + 1 }}</i>{{ $s }}</li>@endforeach</ol>
<ul class="butir">@foreach($p->detail as $d)<li><span><b>{{ $d->layanan->nama_layanan }}</b> {{ $d->jumlahTeks() }}</span><span>Rp{{ number_format($d->harga_saat_pesan * $d->jumlah,0,',','.') }}</span></li>@endforeach</ul>
<dl class="rinci"><div><dt>Total biaya</dt><dd>Rp{{ number_format($p->total_biaya,0,',','.') }}</dd></div><div><dt>Estimasi selesai</dt><dd>{{ $p->estimasi_selesai->format('d/m/Y') }}</dd></div></dl>
