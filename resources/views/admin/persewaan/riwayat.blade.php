@extends('layouts.admin')

@section('title','Riwayat Transaksi')

@section('content')
<h2>Riwayat Transaksi Persewaan</h2>

{{-- ================= FILTER + CETAK ================= --}}
<div class="card" style="margin-bottom:20px;">
    <form method="GET" action="/admin/persewaan/riwayat"
        style="display:flex; gap:15px; align-items:end; flex-wrap:wrap;">

        <div>
            <label><b>Dari Tanggal</b></label>
            <input type="date" name="tgl_dari"
                value="{{ request('tgl_dari') }}"
                class="form-control">
        </div>

        <div>
            <label><b>Sampai Tanggal</b></label>
            <input type="date" name="tgl_sampai"
                value="{{ request('tgl_sampai') }}"
                class="form-control">
        </div>

        <div style="display:flex; gap:8px;">
            <button class="btn btn-add">Filter</button>
            <a href="/admin/persewaan/riwayat" class="btn btn-back">Reset</a>
        </div>

        {{-- ===== CETAK ===== --}}
        <div style="margin-left:auto; display:flex; gap:8px;">
            <a href="{{ route('riwayat.print', request()->query()) }}"
                target="_blank"
                class="btn btn-edit">
                Cetak / Save PDF
            </a>



        </div>
    </form>
</div>

{{-- ================= REKAP TOTAL ================= --}}
<div class="card" style="margin-bottom:20px;">
    <h3>
        Total Transaksi :
        <span style="color:#16a34a;">
            Rp {{ number_format($totalRekap) }}
        </span>
    </h3>

    @if(request('tgl_dari') || request('tgl_sampai'))
    <small>
        Periode :
        {{ request('tgl_dari') ?? '-' }}
        s/d
        {{ request('tgl_sampai') ?? '-' }}
    </small>
    @else
    <small>Periode : Semua Transaksi</small>
    @endif
</div>

{{-- ================= TABEL RIWAYAT ================= --}}
<div class="card">
    <table class="table">
        <tr>
            <th>No</th>
            <th>Nama Penyewa</th>
            <th>Tanggal</th>
            <th>Barang</th>
            <th>Total Harga</th>
            <th>Status</th>
            <th>Aksi</th>
            <th>Denda</th>
            <th>Total Bayar</th>
        </tr>

        @forelse($persewaan as $p)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $p->nama_penyewa }}</td>
            <td>
                {{ $p->tgl_sewa_format }}
                s/d <br>
                {{ $p->tgl_kembali_format }}
            </td>
            <td>
                @foreach($p->details as $d)
                {{ $d->nama_barang }} ({{ $d->qty }})<br>
                @endforeach
            </td>
            <td>Rp {{ number_format($p->total_harga) }}</td>
            <td style="color:green;font-weight:bold;">
                {{ ucfirst($p->status) }}
            </td>
            <td>
                <a href="/admin/persewaan/riwayat/{{ $p->id }}"
                    class="btn btn-edit">
                    Detail
                </a>
            </td>
            <td>Rp {{ number_format($p->denda) }}</td>
            <td>Rp {{ number_format($p->total_harga + $p->denda) }}</td>

        </tr>
        @empty
        <tr>
            <td colspan="7" style="text-align:center;">
                Tidak ada data transaksi
            </td>
        </tr>
        @endforelse
    </table>
</div>
@endsection