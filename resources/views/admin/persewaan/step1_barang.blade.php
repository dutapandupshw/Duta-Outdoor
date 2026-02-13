@extends('layouts.admin')

@section('title','Tambah Persewaan - Pilih Barang')

@section('content')
<h2>Pilih Barang</h2>

<div style="display:flex; gap:12px; margin-bottom:20px; align-items:center; flex-wrap:wrap">

    {{-- SEARCH --}}
    <input type="text"
        id="searchBarang"
        placeholder="Cari nama barang..."
        autocomplete="off"
        style="
        padding:8px 12px;
        width:260px;
        border:1px solid #ccc;
        border-radius:6px;
    ">


    {{-- FILTER KATEGORI --}}
    <select id="filterKategori"
        style="
            padding:8px 12px;
            border:1px solid #ccc;
            border-radius:6px;
        ">
        <option value="">Semua Kategori</option>
        @foreach($barang->pluck('kategori')->unique('id') as $k)
        @if($k)
        <option value="{{ $k->id }}">
            {{ $k->nama_kategori }}
        </option>
        @endif
        @endforeach
    </select>

</div>


<form method="POST" action="/admin/persewaan/step-barang">
    @csrf

    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:20px">

        @foreach($barang as $b)
        <div class="barang-card"
            data-nama="{{ strtolower($b->nama_barang) }}"
            data-kategori="{{ $b->kategori_id }}"
            style="border:1px solid #ddd;border-radius:12px;padding:12px;background:#fff">


            {{-- GAMBAR --}}
            <img src="{{ asset('storage/'.$b->gambar) }}"
                style="width:100%;height:150px;object-fit:cover;border-radius:8px">

            {{-- INFO --}}
            <h4 style="margin:8px 0 4px">{{ $b->nama_barang }}</h4>
            <div style="font-size:13px;color:#555">
                Harga : Rp {{ number_format($b->harga_sewa) }} / hari <br>
                Stok tersedia : {{ $b->units->where('status','tersedia')->count() }}
            </div>

            <hr>

            {{-- LIST UNIT --}}
            <div style="max-height:130px;overflow:auto">

                @foreach($b->units as $u)

                @php
                $disabled = $u->status !== 'tersedia';
                @endphp

                <label
                    style="
                    display:flex;
                    align-items:center;
                    gap:6px;
                    font-size:13px;
                    margin-bottom:4px;
                    
                ">
                    <input type="checkbox"
                        class="unit-checkbox"
                        name="barang_unit_ids[]"
                        value="{{ $u->id }}"
                        data-barang-id="{{ $b->id }}"
                        data-barang-nama="{{ $b->nama_barang }}"
                        data-harga="{{ $b->harga_sewa }}"
                        {{ $disabled ? 'disabled' : '' }}>


                    {{ $u->kode_unit }}

                    @if($u->status === 'disewa')
                    <small style="color:red">(disewa)</small>
                    @elseif($u->status === 'rusak')
                    <small style="color:red">(rusak)</small>
                    @endif
                </label>

                @endforeach

            </div>

        </div>
        @endforeach

    </div>

    <hr>
    <h3>Barang Dipilih</h3>

    <table class="table" id="tabelRingkasan">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Qty</th>
                <th>Harga / Hari</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="5" style="text-align:center;color:#777">
                    Belum ada barang dipilih
                </td>
            </tr>
        </tbody>
    </table>

    <h3 style="text-align:right;margin-top:10px;">
        Total Sewa/Hari :
        <span id="grandTotal">Rp 0</span>
    </h3>


    <hr>

    <button class="btn btn-success">Berikutnya →</button>
    <a href="/admin/persewaan" class="btn btn-back">Batal</a>

</form>


{{-- ================= STYLE ================= --}}
<style>
    .barang-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 20px;
    }

    .barang-card {
        border: 1px solid #ddd;
        border-radius: 10px;
        padding: 12px;
        background: #fff;
    }

    .barang-img img {
        width: 100%;
        height: 150px;
        object-fit: cover;
        border-radius: 8px;
    }

    .no-img {
        height: 150px;
        background: #eee;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        color: #777;
    }

    .barang-info h4 {
        margin: 10px 0 4px;
    }

    .barang-units {
        margin-top: 8px;
        max-height: 120px;
        overflow: auto;
        border-top: 1px dashed #ddd;
        padding-top: 6px;
    }

    .unit-label {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        margin-bottom: 4px;
    }
</style>

{{-- ================= SCRIPT ================= --}}
<script>
    const tableBody = document.querySelector('#tabelRingkasan tbody');
    const grandTotalEl = document.getElementById('grandTotal');

    function updateTable() {
        const checked = document.querySelectorAll('.unit-checkbox:checked');

        const map = {};
        let grandTotal = 0;

        checked.forEach(cb => {
            // ambil harga sebagai number
            const harga = parseInt(cb.dataset.harga);

            if (!map[cb.dataset.barangId]) {
                map[cb.dataset.barangId] = {
                    nama: cb.dataset.barangNama,
                    harga: harga,
                    qty: 0
                };
            }
            map[cb.dataset.barangId].qty++;
        });

        tableBody.innerHTML = '';

        const keys = Object.keys(map);

        if (keys.length === 0) {
            tableBody.innerHTML = `
            <tr>
                <td colspan="5" style="text-align:center;color:#777">
                    Belum ada barang dipilih
                </td>
            </tr>
        `;
            grandTotalEl.innerText = 'Rp 0';
            return;
        }

        let no = 1;

        keys.forEach(k => {
            const item = map[k];
            const total = item.qty * item.harga;
            grandTotal += total;

            tableBody.innerHTML += `
            <tr>
                <td>${no++}</td>
                <td>${item.nama}</td>
                <td>${item.qty}</td>
                <td>Rp ${item.harga.toLocaleString('id-ID')}</td>
                <td>Rp ${total.toLocaleString('id-ID')}</td>
            </tr>
        `;
        });

        grandTotalEl.innerText = 'Rp ' + grandTotal.toLocaleString('id-ID');
    }

    // event listener checkbox
    document.querySelectorAll('.unit-checkbox')
        .forEach(cb => {
            cb.addEventListener('change', updateTable);
        });

    document.addEventListener('DOMContentLoaded', function() {

        const searchInput = document.getElementById('searchBarang');
        const filterKategori = document.getElementById('filterKategori');
        const cards = document.querySelectorAll('.barang-card');

        function filterBarangRealtime() {
            const keyword = searchInput.value.toLowerCase().trim();
            const kategori = filterKategori ? filterKategori.value : '';

            cards.forEach(card => {
                const nama = card.dataset.nama;
                const kat = card.dataset.kategori;

                let tampil = true;

                // 🔍 realtime search
                if (keyword && !nama.includes(keyword)) {
                    tampil = false;
                }

                // 📂 filter kategori
                if (kategori && kat !== kategori) {
                    tampil = false;
                }

                card.style.display = tampil ? 'block' : 'none';
            });
        }

        // ⌨️ REALTIME SAAT NGETIK
        searchInput.addEventListener('input', filterBarangRealtime);

        // 🔽 REALTIME SAAT GANTI KATEGORI
        if (filterKategori) {
            filterKategori.addEventListener('change', filterBarangRealtime);
        }

    });
</script>


@endsection