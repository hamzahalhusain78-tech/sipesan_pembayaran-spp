<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Santri;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class SantriController extends Controller
{
    public function index(Request $request)
    {
        $santri = Santri::with('wali')
            ->when($request->search, fn ($query, $search) =>
                $query->where(fn ($q) => $q->where('nama_santri', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%"))
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.santri.index', compact('santri'));
    }

    public function create()
    {
        return view('admin.santri.create', [
            'wali' => User::where('role', 'wali')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Santri::create($request->validate([
            'user_id' => ['nullable', 'exists:users,id'],
            'nis' => ['required', 'max:30', 'unique:santri,nis'],
            'nama_santri' => ['required', 'max:150'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'tempat_lahir' => ['nullable', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date'],
            'kelas' => ['required', 'max:50'],
            'nama_orang_tua' => ['nullable', 'max:150'],
            'no_telepon' => ['nullable', 'max:20'],
            'alamat' => ['nullable'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]));

        return redirect()->route('admin.santri.index')->with('success', 'Data santri berhasil ditambahkan.');
    }

    public function edit(Santri $santri)
    {
        return view('admin.santri.edit', [
            'santri' => $santri,
            'wali' => User::where('role', 'wali')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Santri $santri)
    {
        $santri->update($request->validate([
            'user_id' => ['nullable', 'exists:users,id'],
            'nis' => ['required', 'max:30', 'unique:santri,nis,' . $santri->id],
            'nama_santri' => ['required', 'max:150'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'tempat_lahir' => ['nullable', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date'],
            'kelas' => ['required', 'max:50'],
            'nama_orang_tua' => ['nullable', 'max:150'],
            'no_telepon' => ['nullable', 'max:20'],
            'alamat' => ['nullable'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]));

        return redirect()->route('admin.santri.index')->with('success', 'Data santri berhasil diperbarui.');
    }

    public function destroy(Santri $santri)
    {
        try {
            DB::transaction(function () use ($santri) {
                foreach ($santri->tagihan as $tagihan) {
                    $tagihan->pembayaran()->delete();
                    $tagihan->delete();
                }

                $santri->delete();
            });
        } catch (Throwable $exception) {
            report($exception);

            return redirect()->route('admin.santri.index')
                ->with('error', 'Santri tidak dapat dihapus karena terjadi kendala database.');
        }

        return redirect()->route('admin.santri.index')->with('success', 'Data santri berhasil dihapus.');
    }
}
