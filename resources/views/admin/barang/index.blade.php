@extends('layouts.admin')

@section('title', 'Barang | Persewaan Peralatan Outdoor')

@section('content')
<h2>Data Barang</h2>

{{-- ===== PESAN SUCCESS ===== --}}
@if(session('success'))
<p style="color:green;margin-top:10px;">
    {{ session('success') }}
</p>
@endif

{{-- ===== PESAN ERROR (BARANG MASIH DISEWA) ===== --}}
@if(session('error'))
<p style="color:red;margin-top:10px;">
    {{ session('error') }}
</p>
@endif

<div style="
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:15px;
">
    {{-- TOMBOL TAMBAH --}}
    <a href="/admin/barang/create" class="btn btn-add">
        + Tambah Barang
    </a>

    {{-- FILTER KATEGORI --}}
    <form method="GET" action="/admin/barang">
        <label><b>Filter Kategori:</b></label>
        <select name="kategori_id" onchange="this.form.submit()">
            <option value="">Semua Kategori</option>
            @foreach($kategori as $k)
            <option value="{{ $k->id }}"
                {{ request('kategori_id') == $k->id ? 'selected' : '' }}>
                {{ $k->nama_kategori }}
            </option>
            @endforeach
        </select>
    </form>
</div>

<table class="table">
    <tr>
        <th>No</th>
        <th>Gambar</th>
        <th>Nama Barang</th>
        <th>Kategori</th>
        <th>Stok</th>
        <th>Harga / Hari</th>
        <th>Aksi</th>
    </tr>

    @forelse($barang as $b)
    @php
        // CEK APAKAH BARANG MASIH DISEWA
        $masihDisewa = $b->persewaanDetails
            ->where('persewaan.status','disewa')
            ->count();
    @endphp
    <tr>
        <td>{{ $loop->iteration }}</td>

        <td>
            @if($b->gambar)
                <img src="{{ asset('storage/'.$b->gambar) }}"
                    width="60" style="border-radius:6px;">
            @else
                -
            @endif
        </td>

        <td>{{ $b->nama_barang }}</td>
        <td>{{ $b->kategori->nama_kategori ?? '-' }}</td>
        <td>{{ $b->stok }}</td>
        <td>Rp {{ number_format($b->harga_sewa) }}</td>

        <td>
            <div class="action">
                <a href="/admin/barang/{{ $b->id }}/edit"
                    class="btn btn-edit">
                    Edit
                </a>

                <form action="/admin/barang/{{ $b->id }}"
                    method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')

                    <button type="button"
                        class="btn btn-delete btn-hapus-barang"
                        data-disewa="{{ $masihDisewa }}">
                        Hapus
                    </button>
                </form>
            </div>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="7"
            style="text-align:center; color:#888;">
            Tidak ada data barang
        </td>
    </tr>
    @endforelse
</table>

{{-- ===== SCRIPT POPUP ===== --}}
<script>
document.querySelectorAll('.btn-hapus-barang')
    .forEach(function (btn) {

        btn.addEventListener('click', function () {

            const masihDisewa = parseInt(this.dataset.disewa);
            const form = this.closest('form');

            // ❌ MASIH DISEWA
            if (masihDisewa > 0) {
                alert(
                    'Barang tidak bisa dihapus karena masih dalam status disewa.'
                );
                return;
            }

            // ✅ AMAN DIHAPUS
            openConfirmModal(
                form,
                'Hapus Barang',
                'Barang ini akan dihapus PERMANEN.\nRiwayat transaksi tetap aman.'
            );
        });
    });
</script>
@endsection
