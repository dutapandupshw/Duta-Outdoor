<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $kategori = Kategori::all();

        // LOAD RELASI UNTUK CEK STATUS SEWA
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
            'kategori_id' => 'required',
            'nama_barang' => 'required',
            'stok' => 'required|numeric',
            'harga_sewa' => 'required|numeric',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = $request->only([
            'kategori_id',
            'nama_barang',
            'stok',
            'harga_sewa'
        ]);

        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('barang', 'public');
            $data['gambar'] = $path;
        }


        Barang::create($data);

        return redirect('/admin/barang')
            ->with('success', 'Barang berhasil ditambahkan');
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
            'stok' => 'required|numeric',
            'harga_sewa' => 'required|numeric',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = $request->only([
            'kategori_id',
            'nama_barang',
            'stok',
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

        return redirect('/admin/barang')
            ->with('success', 'Barang berhasil diperbarui');
    }

    public function destroy($id)
    {
        $barang = Barang::with('persewaanDetails.persewaan')
            ->findOrFail($id);

        // 🔒 CEK: APAKAH MASIH DISEWA?
        $masihDisewa = $barang->persewaanDetails
            ->where('persewaan.status', 'disewa')
            ->count();

        if ($masihDisewa > 0) {
            return redirect()->back()->with(
                'error',
                'Barang tidak bisa dihapus karena masih dalam status disewa'
            );
        }

        // HAPUS GAMBAR
        if ($barang->gambar) {
            Storage::disk('public')->delete($barang->gambar);
        }

        // HAPUS BARANG
        $barang->delete();

        return redirect('/admin/barang')
            ->with('success', 'Barang berhasil dihapus');
    }
}
