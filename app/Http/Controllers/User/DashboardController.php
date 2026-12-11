<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Santri;
use App\Models\TagihanSpp;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $santri = Santri::where('user_id', Auth::id())
            ->with(['tagihan.pembayaran'])
            ->get();

        $santriIds = $santri->pluck('id');

        $tagihan = TagihanSpp::whereIn('santri_id', $santriIds)
            ->with(['santri', 'pembayaran'])
            ->latest()
            ->get();

        $pembayaran = Pembayaran::whereHas('tagihan', function ($query) use ($santriIds) {
            $query->whereIn('santri_id', $santriIds);
        })
            ->with(['tagihan.santri'])
            ->latest('tanggal_pembayaran')
            ->get();

        $totalTagihan = $tagihan->sum('nominal');
        $totalDibayar = $pembayaran
            ->where('status', 'diterima')
            ->sum('jumlah_bayar');
        $jumlahMenunggu = $pembayaran->where('status', 'menunggu')->count();

        return view('dashboard', [
            'santri' => $santri,
            'tagihan' => $tagihan,
            'pembayaran' => $pembayaran,
            'totalTagihan' => $totalTagihan,
            'totalDibayar' => $totalDibayar,
            'sisaPembayaran' => max(0, $totalTagihan - $totalDibayar),
            'jumlahMenunggu' => $jumlahMenunggu,
        ]);
    }
}
