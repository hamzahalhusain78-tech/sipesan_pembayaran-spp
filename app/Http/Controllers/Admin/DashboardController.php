<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Santri;
use App\Models\TagihanSpp;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'jumlahSantri' => Santri::where('status', 'aktif')->count(),
            'jumlahWali' => User::where('role', 'wali')->count(),
            'jumlahTagihan' => TagihanSpp::count(),
            'jumlahPembayaran' => Pembayaran::where('status', 'menunggu')->count(),
            'tagihanTerbaru' => TagihanSpp::with('santri')->latest()->take(5)->get(),
            'pembayaranTerbaru' => Pembayaran::with(['tagihan.santri'])->latest()->take(5)->get(),
            'pembayaranMenunggu' => Pembayaran::with(['tagihan.santri'])
                ->where('status', 'menunggu')
                ->latest('tanggal_pembayaran')
                ->take(5)
                ->get(),
        ]);
    }
}
