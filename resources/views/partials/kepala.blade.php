<header class="kepala"><div class="wadah">
<a class="merek" href="{{ route('home') }}">@include('partials.ikon', ['nama' => 'mesin'])<span>SIANDRY<small>Laundry Bu Elvi Faridah</small></span></a>
<nav class="menu" aria-label="Utama"><a href="{{ route('home') }}#layanan">Layanan &amp; Harga</a><a href="{{ route('home') }}#cara">Cara Kerja</a><a href="{{ route('home') }}#tanya">Tanya Jawab</a></nav>
@auth('pelanggan')<a class="tombol" href="{{ route('akun') }}">Akun Saya</a>@else<a class="tombol" href="{{ route('masuk') }}">Masuk</a>@endauth
</div></header>
