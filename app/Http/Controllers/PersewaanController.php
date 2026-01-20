<?php

namespace App\Http\Controllers;

use App\Models\Persewaan;
use App\Models\PersewaanDetail;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class PersewaanController extends Controller
{
    /* =======================
     * INDEX
     * ======================= */
    public function index()
    {
        $persewaan = Persewaan::with('details')
            ->where('status', 'disewa')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.persewaan.index', compact('persewaan'));
    }

    /* =======================
     * CREATE
     * ======================= */
    public function create()
    {
        $barang = Barang::all();
        return view('admin.persewaan.create', compact('barang'));
    }

    /* =======================
     * STORE
     * ======================= */
    public function store(Request $request)
    {
        $request->validate([
            'nama_penyewa'      => 'required',
            'no_hp'             => 'required',
            'tgl_sewa'          => 'required|date',
            'tgl_kembali'       => 'required|date|after_or_equal:tgl_sewa',
            'jaminan_sewa'      => 'required',
            'barang_id'         => 'required|array',
            'qty'               => 'required|array',
            'metode_pembayaran' => 'required',
        ]);

        $lama = Carbon::parse($request->tgl_sewa)
            ->diffInDays(Carbon::parse($request->tgl_kembali));
        if ($lama < 1) $lama = 1;

        DB::beginTransaction();

        try {
            $persewaan = Persewaan::create([
                'nama_penyewa'      => $request->nama_penyewa,
                'no_hp'             => $request->no_hp,
                'tgl_sewa'          => $request->tgl_sewa,
                'tgl_kembali'       => $request->tgl_kembali,
                'lama_sewa'         => $lama,
                'jaminan_sewa'      => $request->jaminan_sewa,
                'total_harga'       => 0,
                'status'            => 'disewa',
                'metode_pembayaran' => $request->metode_pembayaran,
                'uang_bayar'        => $request->uang_bayar ?? 0,
                'kembalian'         => $request->kembalian ?? 0,
            ]);

            $total = 0;

            foreach ($request->barang_id as $i => $barangId) {
                if (!$barangId) continue;

                $qty = max(1, (int) ($request->qty[$i] ?? 1));
                $barang = Barang::findOrFail($barangId);

                if ($barang->stok < $qty) {
                    DB::rollBack();
                    return back()->with('error', 'Stok ' . $barang->nama_barang . ' tidak mencukupi');
                }

                $barang->decrement('stok', $qty);

                $subtotal = $barang->harga_sewa * $qty * $lama;

                PersewaanDetail::create([
                    'persewaan_id' => $persewaan->id,
                    'barang_id'    => $barang->id,
                    'nama_barang'  => $barang->nama_barang,
                    'harga_sewa'   => $barang->harga_sewa,
                    'qty'          => $qty,
                    'subtotal'     => $subtotal,
                ]);

                $total += $subtotal;
            }

            $persewaan->update(['total_harga' => $total]);

            DB::commit();
            return redirect('/admin/persewaan')
                ->with('success', 'Persewaan berhasil disimpan');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Transaksi dibatalkan');
        }
    }

    /* =======================
     * DETAIL + STRUK
     * ======================= */
    public function show($id)
    {
        $persewaan = Persewaan::with('details')->findOrFail($id);
        return view('admin.persewaan.detail', compact('persewaan'));
    }

    /* =======================
     * KEMBALIKAN
     * ======================= */
    public function kembalikan($id)
    {
        $persewaan = Persewaan::with('details')->findOrFail($id);

        if ($persewaan->status === 'kembali') {
            return back()->with('error', 'Sudah dikembalikan');
        }

        foreach ($persewaan->details as $detail) {
            if ($detail->barang) {
                $detail->barang->increment('stok', $detail->qty);
            }
        }

        $persewaan->update(['status' => 'kembali']);

        return redirect('/admin/persewaan')
            ->with('success', 'Barang berhasil dikembalikan');
    }

    /* =======================
     * RIWAYAT
     * ======================= */
    public function riwayat(Request $request)
    {
        $query = Persewaan::with('details')
            ->where('status', 'kembali');

        if ($request->filled('tgl_dari') && $request->filled('tgl_sampai')) {
            $query->whereBetween('tgl_sewa', [
                $request->tgl_dari,
                $request->tgl_sampai
            ]);
        }

        $persewaan = $query->orderBy('tgl_sewa', 'desc')->get();
        $totalRekap = $persewaan->sum('total_harga');

        return view('admin.persewaan.riwayat', compact(
            'persewaan',
            'totalRekap'
        ));
    }

    /* =======================
     * DETAIL RIWAYAT
     * ======================= */
    public function detailRiwayat($id)
    {
        $persewaan = Persewaan::with('details')
            ->where('status', 'kembali')
            ->findOrFail($id);

        return view('admin.persewaan.detail_riwayat', compact('persewaan'));
    }

    /* =======================
     * PRINT LAPORAN (PDF VIA BROWSER)
     * ======================= */
    public function printRiwayat(Request $request)
    {
        $query = Persewaan::with('details')
            ->where('status', 'kembali');

        if ($request->filled('tgl_dari') && $request->filled('tgl_sampai')) {
            $query->whereBetween('tgl_sewa', [
                $request->tgl_dari,
                $request->tgl_sampai
            ]);
        }

        $persewaan = $query->orderBy('tgl_sewa', 'asc')->get();
        $totalRekap = $persewaan->sum('total_harga');

        return view('admin.persewaan.print', compact(
            'persewaan',
            'totalRekap'
        ));
    }

    /* =======================
     * UPLOAD BUKTI
     * ======================= */
    public function uploadBukti(Request $request, $id)
    {
        $request->validate([
            'bukti_pembayaran' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $persewaan = Persewaan::findOrFail($id);

        if ($persewaan->bukti_pembayaran) {
            Storage::disk('public')->delete($persewaan->bukti_pembayaran);
        }

        $path = $request->file('bukti_pembayaran')
            ->store('bukti-pembayaran', 'public');

        $persewaan->update(['bukti_pembayaran' => $path]);

        return back()->with('success', 'Bukti pembayaran berhasil diupload');
    }
}
