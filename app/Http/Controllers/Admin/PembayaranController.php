<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\TagihanSpp;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Throwable;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        $pembayaran = Pembayaran::with(['tagihan.santri'])
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->latest('tanggal_pembayaran')
            ->paginate(10)
            ->withQueryString();

        $jumlahStatus = [
            'semua' => Pembayaran::count(),
            'menunggu' => Pembayaran::where('status', 'menunggu')->count(),
            'diterima' => Pembayaran::where('status', 'diterima')->count(),
            'ditolak' => Pembayaran::where('status', 'ditolak')->count(),
        ];

        return view('admin.pembayaran.index', compact('pembayaran', 'jumlahStatus'));
    }

    public function create()
    {
        $tagihan = TagihanSpp::with('santri')
            ->whereHas('santri', fn ($query) => $query->where('status', 'aktif'))
            ->orderByDesc('tahun')
            ->orderByDesc('bulan')
            ->get();

        return view('admin.pembayaran.create', compact('tagihan'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tagihan_id' => ['required', 'exists:tagihan_spp,id'],
            'tanggal_pembayaran' => ['required', 'date'],
            'jumlah_bayar' => ['required', 'numeric', 'min:1'],
            'metode_pembayaran' => ['required', 'in:tunai,transfer'],
            'bukti_pembayaran' => ['nullable', 'max:255'],
            'status' => ['required', 'in:menunggu,diterima,ditolak'],
            'catatan' => ['nullable'],
        ]);

        $data['kode_pembayaran'] = 'PAY-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6));

        if ($data['status'] !== 'menunggu') {
            $data['diverifikasi_oleh'] = optional($request->user())->id;
            $data['tanggal_verifikasi'] = now();
        }

        Pembayaran::create($data);

        return redirect()->route('admin.pembayaran.index')
            ->with('success', 'Data pembayaran berhasil ditambahkan.');
    }

    public function update(Request $request, Pembayaran $pembayaran)
    {
        $data = $request->validate([
            'status' => ['required', 'in:menunggu,diterima,ditolak'],
            'catatan' => ['nullable'],
        ]);
        $data['diverifikasi_oleh'] = optional($request->user())->id;
        $data['tanggal_verifikasi'] = now();
        $pembayaran->update($data);

        return back()->with('success', 'Status pembayaran berhasil diperbarui.');
    }

    public function destroy(Pembayaran $pembayaran)
    {
        try {
            $pembayaran->delete();
        } catch (Throwable $exception) {
            report($exception);

            return back()->with('error', 'Data pembayaran tidak dapat dihapus.');
        }

        return back()->with('success', 'Data pembayaran berhasil dihapus.');
    }
}
