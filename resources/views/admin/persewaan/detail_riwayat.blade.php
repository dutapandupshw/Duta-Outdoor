@extends('layouts.admin')

@section('title','Detail Riwayat Persewaan')

@section('content')
<h2>Detail Riwayat Persewaan</h2>

<div style="display:flex; gap:30px; align-items:flex-start;">

    {{-- ================= KIRI : DETAIL TRANSAKSI ================= --}}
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
            <p><b>Kembali Real :</b>
                {{ $persewaan->tgl_kembali_real
        ? \Carbon\Carbon::parse($persewaan->tgl_kembali_real)->translatedFormat('d F Y')
        : '-' }}
            </p>



            <p><b>Lama Sewa :</b> {{ $persewaan->lama_sewa }} hari</p>

            <p>
                <b>Status :</b>
                <span style="color:green;font-weight:bold;">Selesai</span>
            </p>

            @if($persewaan->denda > 0)
            <p style="color:red;">
                <b>Total Denda :</b>
                Rp {{ number_format($persewaan->denda) }}
            </p>
            @endif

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

            <hr>
            <br>

            <a href="/admin/persewaan/riwayat" class="btn btn-back">
                Kembali ke Riwayat
            </a>

        </div>
    </div>

    {{-- ================= KANAN : STRUK PEMBAYARAN ================= --}}
    <div style="width:360px; position:sticky; top:100px;">
        <div class="card">

            <h3 style="text-align:center;">DUTA OUTDOOR COLLECTION</h3>
            <p style="text-align:center; font-size:13px; color:#555;">
                Persewaan Peralatan Outdoor
            </p>

            <hr>

            <p style="font-size:14px;">
                Nama : {{ $persewaan->nama_penyewa }}<br>
                No HP : {{ $persewaan->no_hp }}<br>
                Tanggal Sewa : {{ $persewaan->tgl_sewa_format }} <br>
                Tanggal Kembali : {{ $persewaan->tgl_kembali_format }}<br>
                Kembali Real :{{ $persewaan->tgl_kembali_real_format }}<br>
                Lama : {{ $persewaan->lama_sewa }} hari
            </p>

            <hr>

            {{-- BARANG --}}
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

            {{-- TOTAL SEWA --}}
            <p>
                Total Sewa :
                <span style="float:right">
                    Rp {{ number_format($persewaan->total_harga) }}
                </span>
            </p>

            {{-- ================= RINCIAN DENDA ================= --}}
            @if($persewaan->denda > 0)
            <hr>
            <p style="font-weight:bold;">Rincian Denda</p>

            @if($persewaan->denda_telat > 0)
            <p style="color:#b91c1c;">
                Denda Keterlambatan :
                <span style="float:right">
                    Rp {{ number_format($persewaan->denda_telat) }}
                </span>
            </p>
            @endif

            @if($persewaan->denda_rusak > 0)
            <p style="color:#b91c1c;">
                Denda Kerusakan :
                <span style="float:right">
                    Rp {{ number_format($persewaan->denda_rusak) }}
                </span>
            </p>
            @endif
            @endif

            <hr>

            {{-- TOTAL BAYAR --}}
            <p style="font-size:18px;font-weight:bold;">
                Total Bayar :
                <span style="float:right">
                    Rp {{ number_format($persewaan->total_harga + $persewaan->denda) }}
                </span>
            </p>

            <hr>

            <button class="btn btn-edit"
                style="width:100%;"
                onclick="printStruk()">
                🖨 Cetak Struk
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
        Tanggal Kembali : {{ $persewaan->tgl_kembali_format }}<br>
        Kembali Real :{{ $persewaan->tgl_kembali_real_format }}<br>
        Lama : {{ $persewaan->lama_sewa }} hari

        <hr>

        @foreach($persewaan->details as $d)
        {{ $d->nama_barang }}<br>
        {{ $d->qty }} × {{ number_format($d->harga_sewa) }}
        = {{ number_format($d->subtotal) }}<br>
        @endforeach

        <hr>

        Total Sewa :
        {{ number_format($persewaan->total_harga) }}<br>

        @if($persewaan->denda_telat > 0)
        Denda Telat :
        {{ number_format($persewaan->denda_telat) }}<br>
        @endif

        @if($persewaan->denda_rusak > 0)
        Denda Rusak :
        {{ number_format($persewaan->denda_rusak) }}<br>
        @endif


        <hr>

        <b>
            Total Bayar :
            {{ number_format($persewaan->total_harga + $persewaan->denda) }}
        </b>

        <hr>

        <div style="text-align:center;">
            Terima kasih 🙏
        </div>
    </div>
</div>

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