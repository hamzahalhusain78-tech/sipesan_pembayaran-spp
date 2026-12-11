<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\TagihanSpp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PembayaranController extends Controller
{
    public function create()
    {
        $santriIds = Auth::user()->santri()->pluck('id');
        $tagihan = TagihanSpp::whereIn('santri_id', $santriIds)
            ->with('santri')
            ->latest()
            ->get();

        return view('user.pembayaran.create', compact('tagihan'));
    }

    public function store(Request $request)
    {
        $santriIds = Auth::user()->santri()->pluck('id');

        $data = $request->validate([
            'tagihan_id' => ['required'],
            'tanggal_pembayaran' => ['required', 'date'],
            'jumlah_bayar' => ['required', 'numeric', 'min:1'],
            'metode_pembayaran' => ['required', 'in:tunai,transfer'],
            'bukti_pembayaran' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'catatan' => ['nullable', 'max:1000'],
        ]);

        $tagihan = TagihanSpp::whereIn('santri_id', $santriIds)
            ->whereKey($data['tagihan_id'])
            ->first();

        if (! $tagihan) {
            return back()->withErrors(['tagihan_id' => 'Tagihan tidak valid untuk akun Anda.'])->withInput();
        }

        if ($request->hasFile('bukti_pembayaran')) {
            $data['bukti_pembayaran'] = $request->file('bukti_pembayaran')
                ->store('bukti-pembayaran', 'public');
        } else {
            unset($data['bukti_pembayaran']);
        }

        $data['kode_pembayaran'] = 'PAY-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6));
        $data['status'] = 'menunggu';

        Pembayaran::create($data);

        return redirect()->route('dashboard')
            ->with('success', 'Pembayaran berhasil diajukan dan menunggu verifikasi admin.');
    }
}
