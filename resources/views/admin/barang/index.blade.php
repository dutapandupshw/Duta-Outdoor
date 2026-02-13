@extends('layouts.admin')

@section('title','Data Barang')

@section('content')
<h2>Data Barang</h2>

@if(session('success'))
<p style="color:green">{{ session('success') }}</p>
@endif

{{-- ================= TOOLBAR ================= --}}
<div style="
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    margin-bottom:15px;
">

    {{-- KIRI --}}
    <a href="/admin/barang/create" class="btn btn-add">
        + Tambah Barang
    </a>

    {{-- TENGAH --}}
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

    {{-- KANAN --}}
    <select id="filterKategori"
        style="
        padding:8px 12px;
        border:1px solid #ccc;
        border-radius:6px;
    ">
        <option value="">Semua Kategori</option>

        {{-- 🔥 TAMBAHAN PALING ATAS --}}
        <option value="rusak">Barang Ada Rusaknya</option>

        @foreach($kategori as $k)
        <option value="{{ $k->id }}">
            {{ $k->nama_kategori }}
        </option>
        @endforeach
    </select>

</div>

{{-- ================= TABLE ================= --}}
<table class="table" id="tabelBarang">
    <tr>
        <th>No</th>
        <th>Gambar</th>
        <th>Nama Barang</th>
        <th>Stok</th>
        <th>Rusak</th>
        <th>Harga / Hari</th>
        <th>Aksi</th>
    </tr>

    @foreach($barang as $b)
    @php
    $masihDisewa = $b->persewaanDetails
    ->where('persewaan.status','disewa')
    ->count();
    @endphp

    <tr class="row-barang"
        data-nama="{{ strtolower($b->nama_barang) }}"
        data-kategori="{{ $b->kategori_id }}"
        data-rusak="{{ $b->stok_rusak }}">

        <td>{{ $loop->iteration }}</td>

        <td>
            @if($b->gambar)
            <img src="{{ asset('storage/'.$b->gambar) }}" width="60">
            @endif
        </td>

        <td>{{ $b->nama_barang }}</td>
        <td>{{ $b->stok }}</td>

        <td style="color:red;font-weight:bold;">
            {{ $b->stok_rusak }}
        </td>

        <td>Rp {{ number_format($b->harga_sewa) }}</td>

        <td>
            <a href="/admin/barang/{{ $b->id }}/edit" class="btn btn-edit">
                Edit
            </a>

            {{-- HAPUS --}}
            <form method="POST"
                action="/admin/barang/{{ $b->id }}"
                style="display:inline">
                @csrf
                @method('DELETE')

                <button type="button"
                    class="btn btn-delete btn-hapus"
                    data-disewa="{{ $masihDisewa }}">
                    Hapus
                </button>
            </form>

            {{-- REPAIR --}}
            @if($b->stok_rusak > 0)
            <form method="POST"
                action="/admin/barang/{{ $b->id }}/repair"
                style="display:inline-flex; gap:6px; margin-top:6px;">
                @csrf

                <select name="kode_unit" required>
                    <option value="">-- Pilih Unit Rusak --</option>
                    @foreach($b->units->where('status','rusak') as $u)
                    <option value="{{ $u->kode_unit }}">
                        {{ $u->kode_unit }}
                    </option>
                    @endforeach
                </select>

                <button class="btn btn-warning btn-sm">
                    Repair
                </button>
            </form>
            @endif
        </td>
    </tr>
    @endforeach
</table>

{{-- ================= SCRIPT ================= --}}
<script>
    const searchInput = document.getElementById('searchBarang');
    const filterKategori = document.getElementById('filterKategori');
    const rows = document.querySelectorAll('.row-barang');

    function filterBarang() {
        const keyword = searchInput.value.toLowerCase().trim();
        const kategori = filterKategori.value;

        rows.forEach(row => {
            const namaRow = row.dataset.nama;
            const katRow = row.dataset.kategori;
            const rusakRow = parseInt(row.dataset.rusak);

            const matchNama = namaRow.includes(keyword);

            let matchKategori = true;

            if (kategori === "rusak") {
                matchKategori = rusakRow > 0;
            } else if (kategori) {
                matchKategori = katRow === kategori;
            }

            row.style.display =
                (matchNama && matchKategori) ?
                '' :
                'none';
        });
    }


    searchInput.addEventListener('input', filterBarang);
    filterKategori.addEventListener('change', filterBarang);

    /* HAPUS BARANG */
    document.querySelectorAll('.btn-hapus').forEach(btn => {
        btn.addEventListener('click', function() {
            if (parseInt(this.dataset.disewa) > 0) {
                alert('Barang masih disewa');
                return;
            }
            if (confirm('Yakin hapus barang ini?')) {
                this.closest('form').submit();
            }
        });
    });
</script>
@endsection