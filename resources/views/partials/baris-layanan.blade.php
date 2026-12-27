<div class="baris"><label>Jenis<select name="detail[{{ $i }}][id_layanan]" required>@foreach($layanan as $l)<option value="{{ $l->id_layanan }}" @selected(($d['id_layanan'] ?? null) == $l->id_layanan)>{{ $l->nama_layanan }} (Rp{{ number_format($l->harga_satuan,0,',','.') }}/{{ $l->satuan }})</option>@endforeach</select></label>
<label>Jumlah<input type="number" name="detail[{{ $i }}][jumlah]" value="{{ $d['jumlah'] ?? '' }}" step="0.01" min="0.1" max="999" required></label>
<button type="button" class="tombol putih kecil hapus">Hapus</button></div>
