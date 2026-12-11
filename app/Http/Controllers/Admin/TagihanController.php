<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Santri;
use App\Models\TagihanSpp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class TagihanController extends Controller
{
    public function index()
    {
        $tagihan = TagihanSpp::with('santri')->latest()->paginate(10);
        return view('admin.tagihan.index', compact('tagihan'));
    }

    public function create()
    {
        return view('admin.tagihan.create', [
            'santri' => Santri::where('status', 'aktif')->orderBy('nama_santri')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'santri_id' => ['required', 'exists:santri,id'],
            'bulan' => ['required', 'integer', 'between:1,12'],
            'tahun' => ['required', 'integer', 'digits:4'],
            'nominal' => ['required', 'numeric', 'min:0'],
            'tanggal_jatuh_tempo' => ['required', 'date'],
            'keterangan' => ['nullable'],
        ]);
        $data['dibuat_oleh'] = optional($request->user())->id;

        TagihanSpp::create($data);

        return redirect()->route('admin.tagihan.index')->with('success', 'Tagihan berhasil ditambahkan.');
    }

    public function destroy(TagihanSpp $tagihan)
    {
        try {
            DB::transaction(function () use ($tagihan) {
                $tagihan->pembayaran()->delete();
                $tagihan->delete();
            });
        } catch (Throwable $exception) {
            report($exception);

            return redirect()->route('admin.tagihan.index')
                ->with('error', 'Tagihan tidak dapat dihapus karena terjadi kendala database.');
        }

        return redirect()->route('admin.tagihan.index')
            ->with('success', 'Tagihan dan riwayat pembayarannya berhasil dihapus.');
    }
}
