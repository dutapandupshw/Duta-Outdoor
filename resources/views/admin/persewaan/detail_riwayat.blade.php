@extends('layouts.admin')

@section('title','Detail Riwayat Persewaan')

@section('content')
<h2>Detail Riwayat Persewaan</h2>

<div style="display:flex; gap:30px; align-items:flex-start;">

    {{-- ================= KIRI : DETAIL ================= --}}
    <div style="flex:1">
        <div class="card">

            <p><b>Nama Penyewa :</b> {{ $persewaan->nama_penyewa }}</p>
            <p><b>No HP :</b> {{ $persewaan->no_hp }}</p>
            <p><b>Tanggal Sewa :</b> {{ $persewaan->tgl_sewa }}</p>
            <p><b>Tanggal Kembali :</b> {{ $persewaan->tgl_kembali }}</p>
            <p><b>Lama Sewa :</b> {{ $persewaan->lama_sewa }} hari</p>
            <p><b>Status :</b>
                <span style="color:green;font-weight:bold;">Selesai</span>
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
                    <td>{{ $d->nama_barang }}</td>
                    <td>{{ $d->qty }}</td>
                    <td>Rp {{ number_format($d->harga_sewa) }}</td>
                    <td>Rp {{ number_format($d->subtotal) }}</td>
                </tr>
                @endforeach
            </table>

            <a href="/admin/persewaan/riwayat" class="btn btn-back">
                Kembali ke Riwayat
            </a>

        </div>
    </div>

    {{-- ================= KANAN : STRUK + BUKTI ================= --}}
    <div style="width:360px; position:sticky; top:100px;">
        <div class="card">

            <h3 style="text-align:center; margin-bottom:5px;">
                DUTA OUTDOOR COLLECTION
            </h3>
            <p style="text-align:center; font-size:13px; color:#555;">
                Persewaan Peralatan Outdoor
            </p>

            <hr>

            <p style="font-size:14px;">
                Nama : {{ $persewaan->nama_penyewa }}<br>
                No HP : {{ $persewaan->no_hp }}<br>
                Lama : {{ $persewaan->lama_sewa }} hari
            </p>

            <hr>

            <table style="width:100%; font-size:13px;">
                @foreach($persewaan->details as $d)
                <tr>
                    <td>
                        {{ $d->nama_barang }}<br>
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

            <p style="font-weight:bold;">
                Total :
                <span style="float:right;">
                    Rp {{ number_format($persewaan->total_harga) }}
                </span>
            </p>

            {{-- ===== BUKTI PEMBAYARAN ===== --}}
            @if($persewaan->bukti_pembayaran)
            <hr>
            <h4 style="margin-bottom:8px;">Bukti Pembayaran</h4>

            <img src="{{ asset('storage/'.$persewaan->bukti_pembayaran) }}"
                style="width:100%; border-radius:8px; border:1px solid #ddd;">
            @endif

            <hr>

            <button class="btn btn-edit"
                style="width:100%; margin-top:10px;"
                onclick="printStruk()">
                🖨 Cetak Struk
            </button>

        </div>
    </div>

</div>

{{-- ================= STRUK CETAK ================= --}}
<div id="printArea" style="display:none;">

    {{-- GANTI CLASS: struk-58mm / struk-80mm --}}
    <div class="struk-58mm">

        <div class="struk-title">
            DUTA OUTDOOR COLLECTION
        </div>

        <div class="struk-subtitle">
            Persewaan Peralatan Outdoor
        </div>

        <div class="struk-line"></div>

        <div>
            Nama : {{ $persewaan->nama_penyewa }}<br>
            No HP : {{ $persewaan->no_hp }}<br>
            Tgl Sewa : {{ $persewaan->tgl_sewa }}<br>
            Tgl Kembali : {{ $persewaan->tgl_kembali }}<br>
            Lama : {{ $persewaan->lama_sewa }} hari
        </div>

        <div class="struk-line"></div>

        <table class="struk-table">
            @foreach($persewaan->details as $d)
            <tr>
                <td colspan="2">
                    {{ $d->barang->nama_barang ?? '-' }}
                </td>
            </tr>
            <tr>
                <td>
                    {{ $d->qty }} × {{ number_format($d->harga_sewa) }}
                    × {{ $persewaan->lama_sewa }} hari
                </td>
                <td class="text-right">
                    {{ number_format($d->subtotal) }}
                </td>
            </tr>
            @endforeach
        </table>

        <div class="struk-line"></div>

        <div class="bold">
            Total :
            <span style="float:right">
                Rp {{ number_format($persewaan->total_harga) }}
            </span>
        </div>

        <div class="struk-line"></div>

        <div>
            Metode :
            {{ $persewaan->metode_pembayaran == 'tunai' ? 'Tunai' : 'Non Tunai' }}
        </div>

        @if($persewaan->metode_pembayaran == 'tunai')
        <div>
            Bayar :
            <span style="float:right">
                Rp {{ number_format($persewaan->uang_bayar) }}
            </span>
        </div>

        <div>
            Kembali :
            <span style="float:right">
                Rp {{ number_format($persewaan->kembalian) }}
            </span>
        </div>
        @endif

        <div class="struk-line"></div>

        <div class="text-center">
            Terima kasih 🙏<br>
            Simpan struk ini sebagai<br>
            bukti pembayaran
        </div>

    </div>
</div>

{{-- ================= SCRIPT PRINT ================= --}}
<script>
    function printStruk() {
        let printContents = document.getElementById('printArea').innerHTML;
        let originalContents = document.body.innerHTML;

        document.body.innerHTML = printContents;
        window.print();
        document.body.innerHTML = originalContents;
        location.reload();
    }
</script>
@endsection