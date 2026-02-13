<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangUnit;
use App\Models\Kategori;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $kategori = Kategori::all();

        $query = Barang::with([
            'kategori',
            'persewaanDetails.persewaan'
        ]);

        if ($request->kategori_id) {
            $query->where('kategori_id', $request->kategori_id);
        }

        $barang = $query->get();

        return view('admin.barang.index', compact('barang', 'kategori'));
    }

    public function create()
    {
        $kategori = Kategori::all();
        return view('admin.barang.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori_id'  => 'required',
            'nama_barang'  => 'required',
            'kode_prefix'  => 'required|alpha_num|max:10|unique:barangs,kode_prefix',
            'stok'         => 'required|integer|min:1',
            'harga_sewa'   => 'required|integer',
            'gambar'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        DB::beginTransaction();

        try {
            $path = null;
            if ($request->hasFile('gambar')) {
                $path = $request->file('gambar')->store('barang', 'public');
            }

            $barang = Barang::create([
                'kategori_id' => $request->kategori_id,
                'nama_barang' => $request->nama_barang,
                'kode_prefix' => strtoupper($request->kode_prefix), // 🔥
                'stok'        => $request->stok,
                'stok_rusak'  => 0,
                'harga_sewa'  => $request->harga_sewa,
                'gambar'      => $path,
            ]);

            // 🔥 generate unit
            $barang->generateUnits($request->stok);

            DB::commit();

            return redirect('/admin/barang')
                ->with('success', 'Barang & unit berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }



    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        $kategori = Kategori::all();

        return view('admin.barang.edit', compact('barang', 'kategori'));
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $request->validate([
            'kategori_id' => 'required',
            'nama_barang' => 'required',
            'stok'        => 'required|integer|min:0',
            'harga_sewa'  => 'required|integer',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        DB::beginTransaction();

        try {
            $stokLama = $barang->stok;

            $data = $request->only([
                'kategori_id',
                'nama_barang',
                'harga_sewa'
            ]);

            if ($request->hasFile('gambar')) {
                if ($barang->gambar) {
                    Storage::disk('public')->delete($barang->gambar);
                }
                $data['gambar'] = $request->file('gambar')
                    ->store('barang', 'public');
            }

            $barang->update($data);

            // 🔥 hitung selisih stok
            $selisih = $request->stok - $stokLama;

            if ($selisih > 0) {
                // tambah unit
                $barang->generateUnits($selisih);
                $barang->increment('stok', $selisih);
            } elseif ($selisih < 0) {
                // kurangi unit tersedia saja
                $hapus = abs($selisih);

                $units = BarangUnit::where('barang_id', $barang->id)
                    ->where('status', 'tersedia')
                    ->limit($hapus)
                    ->get();

                if ($units->count() < $hapus) {
                    throw new \Exception('Tidak cukup unit tersedia untuk dikurangi');
                }

                foreach ($units as $u) {
                    $u->delete();
                }

                $barang->decrement('stok', $hapus);
            }

            DB::commit();

            return redirect('/admin/barang')
                ->with('success', 'Barang berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $barang = Barang::with('persewaanDetails.persewaan')
            ->findOrFail($id);

        $masihDisewa = $barang->persewaanDetails
            ->where('persewaan.status', 'disewa')
            ->count();

        if ($masihDisewa > 0) {
            return back()->with(
                'error',
                'Barang tidak bisa dihapus karena masih disewa'
            );
        }

        if ($barang->gambar) {
            Storage::disk('public')->delete($barang->gambar);
        }

        BarangUnit::where('barang_id', $barang->id)->delete();
        $barang->delete();

        return redirect('/admin/barang')
            ->with('success', 'Barang berhasil dihapus');
    }

    /**
     * 🔧 PERBAIKI BARANG RUSAK
     * - unit rusak -> tersedia
     * - stok_rusak turun
     * - stok naik
     */
    public function repair(Request $request, $id)
    {
        $request->validate([
            'kode_unit' => 'required'
        ]);

        DB::beginTransaction();

        try {
            $barang = Barang::findOrFail($id);

            $unit = BarangUnit::where('barang_id', $barang->id)
                ->where('kode_unit', $request->kode_unit)
                ->where('status', 'rusak')
                ->lockForUpdate()
                ->first();

            if (!$unit) {
                return back()->with('error', 'Unit rusak tidak ditemukan');
            }

            // 🔥 perbaiki unit
            $unit->update(['status' => 'tersedia']);

            // 🔥 update stok
            $barang->decrement('stok_rusak', 1);
            $barang->increment('stok', 1);

            DB::commit();

            return back()->with(
                'success',
                'Unit ' . $unit->kode_unit . ' berhasil diperbaiki'
            );
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
}
