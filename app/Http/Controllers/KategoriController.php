<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        // load jumlah barang untuk popup & validasi
        $kategori = Kategori::withCount('barangs')->get();

        return view('admin.kategori.index', compact('kategori'));
    }

    public function create()
    {
        return view('admin.kategori.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required'
        ]);

        Kategori::create([
            'nama_kategori' => $request->nama_kategori
        ]);

        return redirect('/admin/kategori')
            ->with('success', 'Kategori berhasil ditambahkan');
    }

    public function edit($id)
    {
        $kategori = Kategori::findOrFail($id);
        return view('admin.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kategori' => 'required'
        ]);

        $kategori = Kategori::findOrFail($id);
        $kategori->update([
            'nama_kategori' => $request->nama_kategori
        ]);

        return redirect('/admin/kategori')
            ->with('success', 'Kategori berhasil diupdate');
    }

    public function destroy($id)
    {
        $kategori = Kategori::withCount('barangs')->findOrFail($id);

        // 🔒 BLOKIR HAPUS JIKA MASIH DIPAKAI BARANG
        if ($kategori->barangs_count > 0) {
            return redirect()->back()->with(
                'error',
                'Kategori tidak bisa dihapus karena masih digunakan oleh '
                    . $kategori->barangs_count . ' barang'
            );
        }

        $kategori->delete();

        return redirect('/admin/kategori')
            ->with('success', 'Kategori berhasil dihapus');
    }
}
