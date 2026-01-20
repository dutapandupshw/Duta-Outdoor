@extends('layouts.admin')

@section('title','Tambah Persewaan')

@section('content')
<h2>Tambah Persewaan</h2>

<div class="sewa-layout" style="
    display:flex;
    gap:30px;
    align-items:flex-start;
">

    {{-- ================= KIRI : FORM (LEBAR FIX) ================= --}}
    <div style="
        width:700px;
        min-width:700px;
        max-width:700px;
        flex-shrink:0;
    ">
        <div class="form-card" style="overflow-x:hidden;">

            @if(session('error'))
            <div style="color:red; margin-bottom:15px;">
                {{ session('error') }}
            </div>
            @endif

            <form method="POST" action="/admin/persewaan">
                @csrf

                {{-- ===== HIDDEN PEMBAYARAN ===== --}}
                <input type="hidden" name="metode_pembayaran" id="inputMetode">
                <input type="hidden" name="uang_bayar" id="inputUangBayar">
                <input type="hidden" name="kembalian" id="inputKembalian">
                <input type="hidden" name="total_harga" id="inputTotalHarga">

                <div class="form-group">
                    <label>Nama Penyewa</label>
                    <input type="text" name="nama_penyewa" required>
                </div>

                <div class="form-group">
                    <label>No HP</label>
                    <input type="text" name="no_hp" required>
                </div>

                <div class="form-group">
                    <label>Tanggal Sewa</label>
                    <input type="date" name="tgl_sewa" id="tglSewa" required>
                </div>

                <div class="form-group">
                    <label>Tanggal Kembali</label>
                    <input type="date" name="tgl_kembali" id="tglKembali" required>
                </div>

                <div class="form-group">
                    <label>Jaminan Sewa</label>
                    <select name="jaminan_sewa" required style="width:100%; max-width:100%;">
                        <option value="">-- Pilih Jaminan --</option>
                        <option value="KTP">KTP</option>
                        <option value="SIM">SIM</option>
                        <option value="STNK">STNK</option>
                    </select>
                </div>

                <hr>

                <h3>Barang Disewa</h3>

                <div class="table-card">
                    <table class="table table-sewa" id="barangTable">
                        <tr>
                            <th>Barang</th>
                            <th style="width:90px;">Qty</th>
                            <th style="width:80px;">Aksi</th>
                        </tr>

                        <tr>
                            <td>
                                <select name="barang_id[]" required
                                    style="width:100%; max-width:100%;">
                                    <option value="">-- Pilih Barang --</option>
                                    @foreach($barang as $b)
                                    <option value="{{ $b->id }}"
                                        data-harga="{{ $b->harga_sewa }}">
                                        {{ $b->nama_barang }}
                                        (Rp {{ number_format($b->harga_sewa) }}/hari)
                                    </option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input type="number" name="qty[]" value="1" min="1" required>
                            </td>
                            <td>
                                <button type="button" class="btn btn-delete"
                                    onclick="hapusBaris(this)">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    </table>
                </div>

                <br>

                <button type="button" class="btn btn-add" onclick="tambahBaris()">
                    + Tambah Baris Barang
                </button>

                <br><br>

                <div class="form-action">
                    <button type="submit" class="btn btn-add" id="btnSimpan" disabled>
                        Simpan
                    </button>

                    <a href="/admin/persewaan" class="btn btn-back">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- ================= KANAN : PEMBAYARAN (FIX) ================= --}}
    <div style="
        width:400px;
        min-width:400px;
        flex-shrink:0;
        position:sticky;
        top:100px;
    ">
        <div class="card">

            <h3 style="margin-bottom:15px;">Pembayaran</h3>

            <p>
                Lama Sewa:
                <b><span id="catatanHari">1</span> hari</b>
            </p>

            <hr>

            <h4>Rincian Barang</h4>

            <div id="rincianBarang" style="font-size:14px;">
                <em>Belum ada barang</em>
            </div>

            <hr>

            <p>
                Total Bayar:
                <b><span id="catatanTotal">Rp 0</span></b>
            </p>

            <hr>

            <label>Metode Pembayaran</label>
            <select id="metodeBayar" style="width:100%; margin-bottom:10px;">
                <option value="">-- Pilih Metode --</option>
                <option value="tunai">Tunai</option>
                <option value="non_tunai">Non Tunai</option>
            </select>

            {{-- TUNAI --}}
            <div id="tunaiBox" style="display:none;">
                <label>Uang Diterima</label>
                <input type="number" id="uangBayar" style="width:100%;">

                <p style="margin-top:8px;">
                    Kembalian:
                    <b><span id="kembali">Rp 0</span></b>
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
                    <p style="font-size:13px; color:#b91c1c;">
                        sebelum melanjutkan transaksi harap konfirmasi<br>
                        bukti transfer / pembayaran dari user
                    </p>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- ================= SCRIPT ================= --}}
<script>
let totalPembayaran = 0;

function formatRupiah(n) {
    return 'Rp ' + n.toLocaleString('id-ID');
}

function hitungLamaSewa() {
    let s = tglSewa.value;
    let k = tglKembali.value;
    if (!s || !k) return 1;
    let diff = (new Date(k) - new Date(s)) / 86400000;
    return diff < 1 ? 1 : Math.floor(diff);
}

function hitungPembayaran() {
    let rows = document.querySelectorAll('#barangTable tr');
    let lama = hitungLamaSewa();
    let total = 0;
    let html = '';

    rows.forEach((row, i) => {
        if (i === 0) return;

        let select = row.querySelector('select');
        let qty = parseInt(row.querySelector('input').value || 1);
        if (!select.value) return;

        let harga = parseInt(select.selectedOptions[0].dataset.harga);
        let nama = select.selectedOptions[0].text;
        let subtotal = harga * qty * lama;

        total += subtotal;

        html += `
            <div style="margin-bottom:6px;">
                <div>${nama}</div>
                <small>
                    ${qty} × ${formatRupiah(harga)} × ${lama} hari
                    <span style="float:right">${formatRupiah(subtotal)}</span>
                </small>
            </div>`;
    });

    rincianBarang.innerHTML = html || '<em>Belum ada barang</em>';
    totalPembayaran = total;

    catatanHari.innerText = lama;
    catatanTotal.innerText = formatRupiah(total);
    inputTotalHarga.value = total;

    hitungKembalian();
}

function hitungKembalian() {
    let uang = parseInt(uangBayar?.value || 0);
    let kembali = uang - totalPembayaran;

    kembaliEl = document.getElementById('kembali');
    kembaliEl.innerText = formatRupiah(kembali > 0 ? kembali : 0);

    inputUangBayar.value = uang;
    inputKembalian.value = kembali > 0 ? kembali : 0;

    validasiSimpan();
}

function validasiSimpan() {
    let metode = metodeBayar.value;
    btnSimpan.disabled =
        !metode ||
        totalPembayaran <= 0 ||
        (metode === 'tunai' && (parseInt(uangBayar.value || 0) < totalPembayaran));
}

function tambahBaris() {
    let row = barangTable.insertRow(-1);
    row.innerHTML = `
        <td>
            <select name="barang_id[]" required style="width:100%; max-width:100%;">
                <option value="">-- Pilih Barang --</option>
                @foreach($barang as $b)
                <option value="{{ $b->id }}" data-harga="{{ $b->harga_sewa }}">
                    {{ $b->nama_barang }} (Rp {{ number_format($b->harga_sewa) }}/hari)
                </option>
                @endforeach
            </select>
        </td>
        <td><input type="number" name="qty[]" value="1" min="1"></td>
        <td>
            <button type="button" class="btn btn-delete"
                onclick="hapusBaris(this)">Hapus</button>
        </td>`;
}

function hapusBaris(btn) {
    if (barangTable.rows.length > 2) {
        btn.closest('tr').remove();
        hitungPembayaran();
    }
}

document.addEventListener('input', e => {
    if (['barang_id[]','qty[]'].includes(e.target.name)
        || ['tglSewa','tglKembali','uangBayar'].includes(e.target.id)) {
        hitungPembayaran();
    }
});

metodeBayar.addEventListener('change', function() {
    inputMetode.value = this.value;
    tunaiBox.style.display = this.value === 'tunai' ? 'block' : 'none';
    nonTunaiBox.style.display = this.value === 'non_tunai' ? 'block' : 'none';
    validasiSimpan();
});
</script>
@endsection
