@extends('layouts.admin')

@section('title','Detail Persewaan')

@section('content')
<h2>Detail Persewaan</h2>

<div style="display:flex; gap:30px; align-items:flex-start;">

    {{-- ================= KIRI : DETAIL ================= --}}
    <div style="flex:1">
        <div class="card">

            <p><b>Nama Penyewa :</b> {{ $persewaan->nama_penyewa }}</p>
            <p><b>No HP :</b> {{ $persewaan->no_hp }}</p>
            <p><b>Tanggal Sewa :</b>
                {{ \Carbon\Carbon::parse($persewaan->tgl_sewa)->translatedFormat('d F Y') }}
            </p>

            <p><b>Tanggal Kembali :</b>
                {{ \Carbon\Carbon::parse($persewaan->tgl_kembali)->translatedFormat('d F Y') }}
            </p>

            <p><b>Lama Sewa :</b> {{ $persewaan->lama_sewa }} hari</p>
            <p><b>Jaminan :</b> {{ $persewaan->jaminan_sewa }}</p>

            <p>
                <b>Metode Pembayaran :</b>
                <span style="font-weight:bold;">
                    {{ $persewaan->metode_pembayaran === 'tunai' ? 'Tunai' : 'Non Tunai (QRIS)' }}
                </span>
            </p>

            <hr>

            <h3>Barang Disewa</h3>

            <table class="table">
                <tr>
                    <th>Gambar</th>
                    <th>Barang</th>
                    <th>Qty</th>
                    <th>Harga / Hari</th>
                    <th>Subtotal</th>
                </tr>

                @foreach($persewaan->details as $d)
                <tr>
                    <td style="width:80px;">
                        @if($d->barang && $d->barang->gambar)
                        <img src="{{ asset('storage/'.$d->barang->gambar) }}"
                            style="width:60px; border-radius:6px;">
                        @else
                        <span style="color:#888;">-</span>
                        @endif
                    </td>
                    <td>{{ $d->barang->nama_barang ?? '-' }}</td>
                    <td>{{ $d->qty }}</td>
                    <td>Rp {{ number_format($d->harga_sewa) }}</td>
                    <td>Rp {{ number_format($d->subtotal) }}</td>
                </tr>
                @endforeach
            </table>

            <hr>

            <h3>
                Total Bayar :
                <span style="color:#16a34a;">
                    Rp {{ number_format($persewaan->total_harga) }}
                </span>
            </h3>

            <br>

            {{-- KEMBALIKAN --}}
            <form method="POST"
                id="formKembali"
                action="/admin/persewaan/{{ $persewaan->id }}/kembali">

                @csrf

                <input type="hidden" name="rusak_data" id="rusakData">

                <button type="button"
                    class="btn btn-success"
                    onclick="prosesPengembalian()">
                    Kembalikan Barang
                </button>
            </form>


            <br>

            <a href="/admin/persewaan" class="btn btn-back">
                Kembali
            </a>

        </div>
    </div>

    {{-- ================= KANAN : STRUK ================= --}}
    <div style="width:360px; position:sticky; top:100px;">
        <div class="card">

            <h3>STRUK PEMBAYARAN</h3>

            <p><b>Nama :</b> {{ $persewaan->nama_penyewa }}</p>
            <p><b>Tanggal Sewa :</b> {{ $persewaan->tgl_sewa_format }}</p>
            <p><b>Tanggal Kembali :</b> {{ $persewaan->tgl_kembali_format }}</p>
            <p><b>Lama :</b> {{ $persewaan->lama_sewa }} hari</p>

            <hr>

            <table style="width:100%; font-size:13px;">
                @foreach($persewaan->details as $d)
                <tr>
                    <td>
                        {{ $d->barang->nama_barang ?? '-' }}<br>
                        <small>
                            {{ $d->qty }} × {{ number_format($d->harga_sewa) }}
                            × {{ $persewaan->lama_sewa }} hari
                        </small>
                    </td>
                    <td align="right">
                        Rp {{ number_format($d->subtotal) }}
                    </td>
                </tr>
                @endforeach
            </table>

            <hr>

            <p style="font-size:18px; font-weight:bold;">
                Total :
                <span style="float:right">
                    Rp {{ number_format($persewaan->total_harga) }}
                </span>
            </p>

            <hr>

            @if($persewaan->bukti_pembayaran)
            <p><b>Bukti Pembayaran :</b></p>
            <img
                src="{{ asset('storage/'.$persewaan->bukti_pembayaran) }}"
                style="width:200px; border-radius:8px; border:1px solid #ddd;">
            @else
            <p><b>Bukti Pembayaran :</b>
                <span style="color:#888;">Belum ada</span>
            </p>
            @endif


            <hr>

            <button class="btn btn-edit"
                style="width:100%;"
                onclick="printStruk()">
                🖨️ Cetak Struk
            </button>

        </div>
    </div>

</div>

{{-- ================= STRUK CETAK ================= --}}
<div id="printArea" style="display:none;">
    <div class="struk-58mm">
        <div style="text-align:center;font-weight:bold;">
            DUTA OUTDOOR COLLECTION
        </div>
        <div style="text-align:center;font-size:12px;">
            Persewaan Peralatan Outdoor
        </div>

        <hr>

        Nama : {{ $persewaan->nama_penyewa }}<br>
        No HP : {{ $persewaan->no_hp }}<br>
        Tanggal Sewa : {{ $persewaan->tgl_sewa_format }} <br>
        Tanggal Kembali : {{ $persewaan->tgl_kembali_format }} <br>
        Lama : {{ $persewaan->lama_sewa }} hari
        <hr>

        @foreach($persewaan->details as $d)
        {{ $d->barang->nama_barang ?? '-' }}<br>
        {{ $d->qty }} × {{ number_format($d->harga_sewa) }}
        = {{ number_format($d->subtotal) }}<br>
        @endforeach

        <hr>
        Total : Rp {{ number_format($persewaan->total_harga) }}
        <hr>
        Terima kasih 🙏
    </div>
</div>

{{-- DATA POPUP --}}
<div id="popupData"
    data-items='@json($popupItems)'>
</div>


{{-- ================= SCRIPT ================= --}}
<script>
    function printStruk() {
        const html = document.getElementById('printArea').innerHTML;
        const old = document.body.innerHTML;
        document.body.innerHTML = html;
        window.print();
        document.body.innerHTML = old;
        location.reload();
    }

    // ✅ AMBIL DATA UNIT DARI BLADE
    const popupItems = JSON.parse(
        document.getElementById('popupData')?.dataset.items || '[]'
    );

    function prosesPengembalian() {

        if (!confirm('Mulai proses pengembalian barang?')) {
            return;
        }

        let rusak = [];

        for (const barang of popupItems) {
            for (const unit of barang.units) {

                const rusakConfirm = confirm(
                    `Apakah unit ${unit.kode_unit} RUSAK?`
                );

                if (rusakConfirm) {
                    let denda = prompt(
                        `Masukkan denda kerusakan untuk unit ${unit.kode_unit}`,
                        "0"
                    );

                    if (denda === null) denda = 0;

                    denda = parseInt(denda);
                    if (isNaN(denda) || denda < 0) denda = 0;

                    rusak.push({
                        barang_unit_id: unit.id,
                        denda: denda
                    });
                }
            }
        }

        // 🔥 INI KUNCI UTAMA (SELALU TERISI)
        document.getElementById('rusakData').value = JSON.stringify(rusak);

        // 🔥 TIDAK ADA RETURN LAGI
        document.getElementById('formKembali').submit();
    }
</script>


@endsection