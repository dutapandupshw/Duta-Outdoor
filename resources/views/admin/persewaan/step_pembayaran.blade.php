@extends('layouts.admin')

@section('title','Tambah Persewaan - Pembayaran')

@section('content')

@php
use Carbon\Carbon;

$lamaSewa = Carbon::parse($data['tgl_sewa'])
->diffInDays(Carbon::parse($data['tgl_kembali']));
if ($lamaSewa < 1) $lamaSewa=1;

    // 🔥 HITUNG TOTAL FINAL SEKALI
    $totalFinal=0;
    foreach ($data['barang'] as $b) {
    $totalFinal +=($b['subtotal'] * $lamaSewa);
    }
    @endphp

    <h2>Tambah Persewaan</h2>
    <h4>Step 3 : Pembayaran</h4>

    <div class="sewa-layout" style="display:flex; gap:30px; align-items:flex-start;">

        {{-- ================= KIRI : FORM PEMBAYARAN ================= --}}
        <div style="flex:1">
            <div class="card">

                <p><b>Nama Penyewa :</b> {{ $data['nama_penyewa'] }}</p>
                <p><b>No HP :</b> {{ $data['no_hp'] }}</p>
                <p><b>Tanggal :</b> {{ $data['tgl_sewa'] }} s/d {{ $data['tgl_kembali'] }}</p>
                <p><b>Jaminan :</b> {{ $data['jaminan_sewa'] }}</p>

                <hr>

                {{-- ✅ TOTAL FINAL YANG BENAR --}}
                <h3>
                    Total Bayar :
                    <span style="color:#16a34a;">
                        Rp
                        <span id="totalBayar" data-total="{{ $totalFinal }}">
                            {{ number_format($totalFinal) }}
                        </span>
                    </span>
                </h3>

                <hr>

                <form method="POST"
                    action="/admin/persewaan/finish"
                    enctype="multipart/form-data">
                    @csrf

                    <input type="hidden" name="uang_bayar" id="uangInput">

                    <label>Metode Pembayaran</label>
                    <select id="metodeBayar"
                        name="metode_pembayaran"
                        style="width:100%; margin-bottom:10px;">
                        <option value="">-- Pilih Metode --</option>
                        <option value="tunai">Tunai</option>
                        <option value="non_tunai">Non Tunai (QRIS)</option>
                    </select>

                    {{-- TUNAI --}}
                    <div id="tunaiBox" style="display:none;">
                        <label>Uang Diterima</label>
                        <input type="number" id="uangBayar" style="width:100%;">
                        <p style="margin-top:8px;">
                            Kembalian :
                            <b>Rp <span id="kembalian">0</span></b>
                        </p>
                    </div>

                    {{-- NON TUNAI --}}
                    <div id="nonTunaiBox" style="display:none; margin-top:15px;">
                        <div style="text-align:center;">
                            <img src="{{ asset('qris.png') }}"
                                style="width:220px; border-radius:10px; border:1px solid #ddd;">
                            <p style="margin-top:10px; font-weight:bold;">
                                GOPAY : 087764194231
                            </p>
                        </div>

                        <hr>

                        <label>Upload Bukti Pembayaran</label>
                        <input type="file"
                            name="bukti_pembayaran"
                            accept="image/*">
                    </div>

                    <hr>

                    <button class="btn btn-success" id="btnSimpan" disabled>
                        💾 Simpan Persewaan
                    </button>
                </form>

            </div>
        </div>

        {{-- ================= KANAN : RINGKASAN ================= --}}
        <div style="width:360px; position:sticky; top:100px;">
            <div class="card">

                <h4>Ringkasan Sewa</h4>
                <p><b>Lama Sewa :</b> {{ $lamaSewa }} hari</p>

                <table style="width:100%; font-size:13px;">
                    @foreach($data['barang'] as $b)
                    @php $subtotalFinal = $b['subtotal'] * $lamaSewa; @endphp
                    <tr>
                        <td>
                            <b>{{ $b['nama_barang'] }}</b><br>
                            <small>
                                {{ $b['qty'] }} ×
                                Rp {{ number_format($b['harga_sewa']) }}
                                × {{ $lamaSewa }} hari
                            </small>
                        </td>
                        <td align="right">
                            Rp {{ number_format($subtotalFinal) }}
                        </td>
                    </tr>
                    @endforeach
                </table>

                <hr>

                <p><b>Total Bayar</b></p>
                <h2 style="color:#16a34a;">
                    Rp {{ number_format($totalFinal) }}
                </h2>

            </div>
        </div>

    </div>

    {{-- ================= SCRIPT ================= --}}
    <script>
        const totalEl = document.getElementById('totalBayar');
        const TOTAL = parseInt(totalEl.dataset.total || 0);

        const metode = document.getElementById('metodeBayar');
        const tunaiBox = document.getElementById('tunaiBox');
        const nonTunaiBox = document.getElementById('nonTunaiBox');
        const uangBayar = document.getElementById('uangBayar');
        const kembalian = document.getElementById('kembalian');
        const btn = document.getElementById('btnSimpan');
        const uangInput = document.getElementById('uangInput');
        const buktiInput = document.querySelector('input[name="bukti_pembayaran"]');

        metode.addEventListener('change', function() {
            tunaiBox.style.display = this.value === 'tunai' ? 'block' : 'none';
            nonTunaiBox.style.display = this.value === 'non_tunai' ? 'block' : 'none';
            validasi();
        });

        uangBayar?.addEventListener('input', function() {
            const kembali = this.value - TOTAL;
            kembalian.innerText = (kembali > 0 ? kembali : 0).toLocaleString('id-ID');
            uangInput.value = this.value;
            validasi();
        });

        buktiInput?.addEventListener('change', validasi);

        function validasi() {
            if (metode.value === 'tunai') {
                btn.disabled = parseInt(uangBayar.value || 0) < TOTAL;
            } else if (metode.value === 'non_tunai') {
                btn.disabled = buktiInput.files.length === 0;
            } else {
                btn.disabled = true;
            }
        }
    </script>

    @endsection