<?php
namespace App\Http\Controllers;

use App\Models\{Layanan, Pelanggan, Pesanan};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB};
use Illuminate\Support\Str;
use Illuminate\Validation\{Rule, ValidationException};

class LaundryController extends Controller
{
    public function lacak(Request $r)
    {
        $resi = $r->validate(['resi' => 'required|string|max:20'])['resi'];
        return view('home', ['resi' => $resi, 'hasil' => Pesanan::with('detail.layanan')->where('no_resi', strtoupper(trim($resi)))->first()]);
    }

    public function login(Request $r)
    {
        $data = $r->validate(['email' => 'required|email', 'password' => 'required']);
        if (!Auth::attempt($data)) return back()->withErrors(['email' => 'Email atau password salah.']);
        $r->session()->regenerate();
        return redirect()->route('dashboard');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('home');
    }

    public function dashboard(Request $r)
    {
        $q = $r->string('q')->toString();
        $pesanan = Pesanan::with('pelanggan', 'detail.layanan')
            ->when($q, fn ($s) => $s->where(fn ($w) => $w->where('no_resi', 'like', "%$q%")
                ->orWhereHas('pelanggan', fn ($p) => $p->where('nama_pelanggan', 'like', "%$q%"))))
            ->when($r->status, fn ($s, $v) => $s->where('status_pesanan', $v))
            ->latest('id_pesanan')->paginate(8)->withQueryString();

        return view('dashboard', [
            'pesanan' => $pesanan,
            'masuk' => Pesanan::whereDate('tanggal_masuk', today())->count(),
            'proses' => Pesanan::whereNotIn('status_pesanan', ['Selesai', 'Diambil'])->count(),
            'pendapatan' => Pesanan::where('status_bayar', 'Lunas')->sum('total_biaya'),
            'siap' => Pesanan::where('status_pesanan', 'Selesai')->count(),
            'terbaru' => Pesanan::with('pelanggan')->latest('updated_at')->take(6)->get(),
        ]);
    }

    public function baru()
    {
        return view('pesanan', ['layanan' => Layanan::all()]);
    }

    public function simpan(Request $r)
    {
        $r->merge(['no_telepon' => Pelanggan::nomor($r->input('no_telepon'))]);
        $d = $r->validate([
            'nama_pelanggan' => 'required|max:100', 'no_telepon' => 'required|digits_between:8,15', 'alamat' => 'required|max:255',
            'detail' => 'required|array|min:1|max:20',
            'detail.*.id_layanan' => 'required|distinct|exists:layanan,id_layanan',
            'detail.*.jumlah' => 'required|numeric|decimal:0,2|min:0.1|max:999',
            'estimasi_selesai' => 'required|date|after_or_equal:today',
        ], [
            'no_telepon.*' => 'Nomor telepon harus 8 sampai 15 angka.',
            'detail.required' => 'Pilih minimal satu layanan.',
            'detail.*.id_layanan.distinct' => 'Layanan yang sama cukup dimasukkan sekali.',
            'detail.*.jumlah.*' => 'Jumlah harus antara 0,1 dan 999, maksimal dua angka desimal.',
        ]);
        $layanan = Layanan::findMany(array_column($d['detail'], 'id_layanan'))->keyBy('id_layanan');
        foreach ($d['detail'] as $i => $baris) {
            if ($layanan[$baris['id_layanan']]->satuan === 'pcs' && floor((float) $baris['jumlah']) != $baris['jumlah']) {
                throw ValidationException::withMessages(["detail.$i.jumlah" => 'Jumlah untuk satuan pcs harus bilangan bulat.']);
            }
        }
        $p = DB::transaction(function () use ($d, $layanan) {
            $pelanggan = Pelanggan::updateOrCreate(['no_telepon' => $d['no_telepon']],
                ['nama_pelanggan' => $d['nama_pelanggan'], 'alamat' => $d['alamat']]);
            $detail = array_map(fn ($b) => [
                'id_layanan' => $b['id_layanan'], 'jumlah' => $b['jumlah'],
                'harga_saat_pesan' => $layanan[$b['id_layanan']]->harga_satuan,
            ], array_values($d['detail']));
            $pesanan = Pesanan::create([
                'no_resi' => 'SND-'.strtoupper(Str::random(8)),
                'id_pelanggan' => $pelanggan->id_pelanggan, 'id_user' => Auth::id(),
                'total_biaya' => array_sum(array_map(fn ($b) => round($b['harga_saat_pesan'] * $b['jumlah']), $detail)),
                'tanggal_masuk' => today(), 'estimasi_selesai' => $d['estimasi_selesai'],
            ]);
            $pesanan->detail()->createMany($detail);
            return $pesanan;
        });
        return redirect()->route('dashboard')->with('ok', "Pesanan tersimpan. Resi: $p->no_resi");
    }

    public function status(Request $r, Pesanan $pesanan)
    {
        $pesanan->update($r->validate([
            'status_pesanan' => 'required|in:'.implode(',', Pesanan::STATUS),
            'status_bayar' => 'required|in:Belum,Lunas',
        ]));
        return back()->with('ok', "Status $pesanan->no_resi diperbarui.");
    }

    public function layanan()
    {
        return view('layanan', ['layanan' => Layanan::all()]);
    }

    public function simpanLayanan(Request $r, ?Layanan $layanan = null)
    {
        ($layanan ?? new Layanan)->fill($r->validate([
            'nama_layanan' => 'required|max:100', 'deskripsi' => 'required|max:255',
            'satuan' => ['required', Rule::in(Layanan::SATUAN)], 'harga_satuan' => 'required|numeric|min:0',
        ]))->save();
        return back()->with('ok', 'Layanan disimpan.');
    }

    public function laporan()
    {
        return view('laporan', ['pesanan' => Pesanan::with('pelanggan', 'detail.layanan')
            ->whereIn('status_pesanan', ['Selesai', 'Diambil'])->latest('id_pesanan')->get()]);
    }
}
