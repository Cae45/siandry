<?php
namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PelangganController extends Controller
{
    public function masuk(Request $r)
    {
        $r->merge(['no_telepon' => Pelanggan::nomor($r->input('no_telepon'))]);
        $data = $r->validate(['no_telepon' => 'required|string', 'password' => 'required|string'],
            ['no_telepon.required' => 'Isi nomor telepon.', 'password.required' => 'Isi password.']);
        if (!Auth::guard('pelanggan')->attempt($data)) {
            return back()->withInput($r->only('no_telepon'))->withErrors(['no_telepon' => 'Nomor telepon atau password salah.']);
        }
        $r->session()->regenerate();
        return redirect()->route('akun');
    }

    // Nomor resi menjadi bukti bahwa nomor telepon itu memang milik pendaftar.
    public function daftar(Request $r)
    {
        $r->merge(['no_telepon' => Pelanggan::nomor($r->input('no_telepon'))]);
        $d = $r->validate([
            'no_telepon' => 'required|string', 'no_resi' => 'required|string|max:20', 'password' => 'required|string|min:8|max:72|confirmed',
        ], [
            'no_telepon.required' => 'Isi nomor telepon.', 'no_resi.required' => 'Isi nomor resi.', 'password.required' => 'Isi password.',
            'password.min' => 'Password minimal 8 karakter.', 'password.confirmed' => 'Ulangi password dengan isi yang sama.',
        ]);
        $pelanggan = Pelanggan::where('no_telepon', $d['no_telepon'])->whereNull('password')
            ->whereHas('pesanan', fn ($q) => $q->where('no_resi', strtoupper(trim($d['no_resi']))))->first();
        if (!$pelanggan) {
            return back()->withInput($r->only('no_telepon', 'no_resi'))
                ->withErrors(['no_telepon' => 'Nomor telepon dan resi tidak cocok, atau akunnya sudah aktif.']);
        }
        $pelanggan->update(['password' => $d['password']]);
        Auth::guard('pelanggan')->login($pelanggan);
        $r->session()->regenerate();
        return redirect()->route('akun');
    }

    public function akun()
    {
        $pesanan = Auth::guard('pelanggan')->user()->pesanan()->with('detail.layanan')->latest('id_pesanan')->get();
        [$riwayat, $aktif] = $pesanan->partition(fn ($p) => $p->status_pesanan === 'Diambil');
        return view('akun', ['pelanggan' => Auth::guard('pelanggan')->user(), 'aktif' => $aktif, 'riwayat' => $riwayat]);
    }

    public function keluar(Request $r)
    {
        Auth::guard('pelanggan')->logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('home');
    }
}
