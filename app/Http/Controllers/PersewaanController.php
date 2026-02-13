<?php

namespace App\Http\Controllers;

use App\Models\Persewaan;
use App\Models\PersewaanDetail;
use App\Models\Barang;
use App\Models\BarangUnit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class PersewaanController extends Controller
{
    /* =====================================================
     * INDEX (LIST AKTIF)
     * ===================================================== */
    public function index()
    {
        $persewaan = Persewaan::with('details')
            ->where('status', 'disewa')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.persewaan.index', compact('persewaan'));
    }

    /* =====================================================
     * STEP 1 - PILIH BARANG
     * ===================================================== */
    public function stepBarang()
    {
        $barang = Barang::with(['units'])->get();
        return view('admin.persewaan.step1_barang', compact('barang'));
    }

    public function saveStepBarang(Request $request)
    {
        $request->validate([
            'barang_unit_ids'   => 'required|array|min:1',
            'barang_unit_ids.*' => 'exists:barang_units,id',
        ]);

        $units = BarangUnit::with('barang')
            ->whereIn('id', $request->barang_unit_ids)
            ->get();

        foreach ($units as $u) {
            if ($u->status !== 'tersedia') {
                return back()->with('error', 'Unit ' . $u->kode_unit . ' tidak tersedia');
            }
        }

        $items = [];
        $total = 0;

        foreach ($units->groupBy('barang_id') as $group) {
            $barang = $group->first()->barang;
            $qty = $group->count();
            $subtotal = $barang->harga_sewa * $qty;

            $items[] = [
                'barang_id'   => $barang->id,
                'nama_barang' => $barang->nama_barang,
                'harga_sewa'  => $barang->harga_sewa,
                'qty'         => $qty,
                'subtotal'    => $subtotal,
                'unit_ids'    => $group->pluck('id')->toArray(),
            ];

            $total += $subtotal;
        }

        session([
            'persewaan.barang'      => $items,
            'persewaan.total_harga' => $total,
        ]);

        return redirect('/admin/persewaan/step-penyewa');
    }

    /* =====================================================
     * STEP 2 - DATA PENYEWA
     * ===================================================== */
    public function stepPenyewa()
    {
        return view('admin.persewaan.step2_penyewa');
    }

    public function saveStepPenyewa(Request $request)
    {
        $request->validate([
            'nama_penyewa' => 'required',
            'no_hp'        => 'required',
            'tgl_sewa'     => 'required|date',
            'tgl_kembali'  => 'required|date|after_or_equal:tgl_sewa',
            'jaminan_sewa' => 'required',
        ]);

        session([
            'persewaan.nama_penyewa' => $request->nama_penyewa,
            'persewaan.no_hp'        => $request->no_hp,
            'persewaan.tgl_sewa'     => $request->tgl_sewa,
            'persewaan.tgl_kembali'  => $request->tgl_kembali,
            'persewaan.jaminan_sewa' => $request->jaminan_sewa,
        ]);

        return redirect('/admin/persewaan/step-pembayaran');
    }

    /* =====================================================
     * STEP 3 - PEMBAYARAN
     * ===================================================== */
    public function stepPembayaran()
    {
        $data = session('persewaan');

        if (!$data) {
            return redirect('/admin/persewaan/create')
                ->with('error', 'Data persewaan tidak ditemukan');
        }

        return view('admin.persewaan.step_pembayaran', compact('data'));
    }

    /* =====================================================
     * FINAL SUBMIT
     * ===================================================== */
    public function finish(Request $request)
    {
        $data = session('persewaan');

        $request->validate([
            'metode_pembayaran' => 'required',
            // 🔥 TAMBAHAN: wajib bukti jika non tunai
            'bukti_pembayaran'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        DB::beginTransaction();

        try {

            $lama = max(
                1,
                Carbon::parse($data['tgl_sewa'])
                    ->diffInDays(Carbon::parse($data['tgl_kembali']))
            );

            // 🔥 HITUNG TOTAL FINAL DI SERVER
            $totalFinal = 0;

            foreach ($data['barang'] as $item) {
                $totalFinal += $item['harga_sewa'] * $item['qty'] * $lama;
            }

            // ================= SIMPAN PERSEWAAN =================
            $persewaan = Persewaan::create([
                'nama_penyewa'      => $data['nama_penyewa'],
                'no_hp'             => $data['no_hp'],
                'tgl_sewa'          => $data['tgl_sewa'],
                'tgl_kembali'       => $data['tgl_kembali'],
                'lama_sewa'         => $lama,
                'jaminan_sewa'      => $data['jaminan_sewa'],
                'total_harga'       => $totalFinal,
                'status'            => 'disewa',
                'metode_pembayaran' => $request->metode_pembayaran,
                'uang_bayar'        => $request->uang_bayar ?? 0,
                'kembalian'         => max(
                    0,
                    ($request->uang_bayar ?? 0) - $totalFinal
                ),
                'denda'             => 0,
            ]);

            // 🔥 ================= TAMBAHAN UTAMA =================
            // SIMPAN BUKTI PEMBAYARAN JIKA ADA
            if (
                $request->metode_pembayaran === 'non_tunai'
                && $request->hasFile('bukti_pembayaran')
            ) {

                $path = $request->file('bukti_pembayaran')
                    ->store('bukti-pembayaran', 'public');

                $persewaan->bukti_pembayaran = $path;
                $persewaan->save();
            }
            // 🔥 ==================================================

            // ================= DETAIL & UNIT =================
            foreach ($data['barang'] as $item) {

                PersewaanDetail::create([
                    'persewaan_id' => $persewaan->id,
                    'barang_id'    => $item['barang_id'],
                    'nama_barang'  => $item['nama_barang'],
                    'harga_sewa'   => $item['harga_sewa'],
                    'qty'          => $item['qty'],
                    'subtotal'     => $item['harga_sewa'] * $item['qty'] * $lama,
                ]);

                foreach ($item['unit_ids'] as $unitId) {

                    DB::table('persewaan_units')->insert([
                        'persewaan_id'   => $persewaan->id,
                        'barang_unit_id' => $unitId,
                        'created_at'     => now(),
                        'updated_at'     => now(),
                    ]);

                    $unit = BarangUnit::with('barang')->findOrFail($unitId);

                    // unit disewa
                    $unit->update(['status' => 'disewa']);

                    // stok barang berkurang
                    $unit->barang->decrement('stok', 1);
                }
            }

            DB::commit();
            session()->forget('persewaan');

            return redirect('/admin/persewaan/' . $persewaan->id)
                ->with('success', 'Persewaan berhasil disimpan');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }



    /* =====================================================
     * DETAIL & PENGEMBALIAN
     * ===================================================== */
    public function show($id)
    {
        $persewaan = Persewaan::with('details.barang')->findOrFail($id);

        $unitIds = DB::table('persewaan_units')
            ->where('persewaan_id', $persewaan->id)
            ->pluck('barang_unit_id');

        $popupItems = [];

        foreach ($persewaan->details as $d) {
            $units = BarangUnit::whereIn('id', $unitIds)
                ->where('barang_id', $d->barang_id)
                ->get()
                ->map(fn($u) => [
                    'id'        => $u->id,
                    'kode_unit' => $u->kode_unit,
                ])->toArray();

            $popupItems[] = [
                'nama_barang' => $d->barang->nama_barang,
                'units'       => $units,
            ];
        }

        return view('admin.persewaan.detail', compact('persewaan', 'popupItems'));
    }

    /* ================= KEMBALIKAN (FINAL FIX) ================= */
    public function kembalikan(Request $request, $id)
    {



        $persewaan = Persewaan::findOrFail($id);

        if ($persewaan->status === 'kembali') {
            return back()->with('error', 'Sudah dikembalikan');
        }

        DB::beginTransaction();

        try {

            // ================= UNIT TRANSAKSI =================
            $unitIdsTransaksi = DB::table('persewaan_units')
                ->where('persewaan_id', $persewaan->id)
                ->pluck('barang_unit_id')
                ->toArray();

            // ================= DENDA RUSAK =================
            $rusakData = json_decode($request->input('rusak_data', '[]'), true);

            $rusakUnitIds = [];
            $dendaKerusakan = 0;

            foreach ($rusakData as $r) {

                if (!isset($r['barang_unit_id'])) continue;

                $unit = BarangUnit::with('barang')->findOrFail($r['barang_unit_id']);
                $denda = (int) ($r['denda'] ?? 0);

                if ($denda > 0) {

                    // 1️⃣ unit jadi rusak
                    $unit->update(['status' => 'rusak']);

                    // 2️⃣ stok rusak NAIK (stok normal TIDAK DIUBAH)
                    $unit->barang->increment('stok_rusak', 1);

                    // 3️⃣ catat
                    $rusakUnitIds[] = $unit->id;
                    $dendaKerusakan += $denda;
                }
            }

            // ================= DENDA TELAT =================
            $tglSeharusnya = Carbon::parse($persewaan->tgl_kembali)->startOfDay();
            $tglReal = Carbon::now()->startOfDay();

            $hariTelat = $tglReal->gt($tglSeharusnya)
                ? $tglSeharusnya->diffInDays($tglReal)
                : 0;

            $dendaTelat = $hariTelat * 25000;

            // ================= UNIT BAIK =================
            $unitBaik = BarangUnit::whereIn('id', $unitIdsTransaksi)
                ->whereNotIn('id', $rusakUnitIds)
                ->get();

            foreach ($unitBaik as $u) {
                $u->update(['status' => 'tersedia']);

                // 🔥 stok normal NAIK
                $u->barang->increment('stok', 1);
            }

            // ================= UPDATE PERSEWAAN =================
            $persewaan->update([
                'status'           => 'kembali',
                'tgl_kembali_real' => now(),

                // 🔥 SIMPAN TERPISAH
                'denda_telat'      => $dendaTelat,
                'denda_rusak'      => $dendaKerusakan,

                // 🔥 TOTAL
                'denda'            => $dendaTelat + $dendaKerusakan,
            ]);





            DB::commit();

            return redirect('/admin/persewaan')->with(
                'success',
                'Barang dikembalikan | ' .
                    'Telat: ' . $hariTelat . ' hari | ' .
                    'Denda Telat: Rp ' . number_format($dendaTelat) . ' | ' .
                    'Denda Rusak: Rp ' . number_format($dendaKerusakan)
            );
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e->getMessage());
        }
    }


    /* =====================================================
     * RIWAYAT
     * ===================================================== */
    public function riwayat(Request $request)
    {
        $query = Persewaan::with('details')
            ->where('status', 'kembali');

        if ($request->filled('tgl_dari')) {
            $query->whereDate('tgl_sewa', '>=', $request->tgl_dari);
        }

        if ($request->filled('tgl_sampai')) {
            $query->whereDate('tgl_sewa', '<=', $request->tgl_sampai);
        }

        $persewaan = $query
            ->orderBy('id', 'desc') // 🔥 transaksi terbaru pasti di atas
            ->get();


        $totalRekap = $persewaan->sum(fn($p) => $p->total_harga + $p->denda);

        return view('admin.persewaan.riwayat', compact('persewaan', 'totalRekap'));
    }

    public function detailRiwayat($id)
    {
        $persewaan = Persewaan::with('details.barang')->findOrFail($id);
        return view('admin.persewaan.detail_riwayat', compact('persewaan'));
    }

    public function uploadBukti(Request $request, $id)
    {
        $request->validate([
            'bukti_pembayaran' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $persewaan = Persewaan::findOrFail($id);

        // Hapus bukti lama jika ada
        if ($persewaan->bukti_pembayaran) {
            Storage::disk('public')->delete($persewaan->bukti_pembayaran);
        }

        // Simpan bukti baru
        $path = $request->file('bukti_pembayaran')
            ->store('bukti-pembayaran', 'public');

        // SIMPAN MANUAL (ANTI GAGAL)
        $persewaan->bukti_pembayaran = $path;
        $persewaan->save();

        return back()->with('success', 'Bukti pembayaran berhasil diupload');
    }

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

        $persewaan = $query->get();
        $totalRekap = $persewaan->sum(fn($p) => $p->total_harga + $p->denda);

        return view('admin.persewaan.print', compact('persewaan', 'totalRekap'));
    }
}
