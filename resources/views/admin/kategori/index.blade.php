@extends('layouts.admin')

@section('title', 'Kategori | Persewaan Peralatan Outdoor')

@section('content')
<h2>Data Kategori</h2>

<a href="/admin/kategori/create" class="btn btn-add">
    + Tambah Kategori
</a>

@if(session('success'))
<p style="color:green;margin-top:10px;">
    {{ session('success') }}
</p>
@endif

@if(session('error'))
<p style="color:red;margin-top:10px;">
    {{ session('error') }}
</p>
@endif

<table class="table">
    <tr>
        <th width="60">No</th>
        <th>Nama Kategori</th>
        <th width="160">Aksi</th>
    </tr>

    @foreach($kategori as $k)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $k->nama_kategori }}</td>
        <td>
            <div class="action">
                <a href="/admin/kategori/{{ $k->id }}/edit"
                    class="btn btn-edit">
                    Edit
                </a>

                <form action="/admin/kategori/{{ $k->id }}"
                    method="POST"
                    style="display:inline;">
                    @csrf
                    @method('DELETE')

                    <button type="button"
                        class="btn btn-delete btn-hapus-kategori"
                        data-jumlah="{{ $k->barangs_count }}"
                        data-nama="{{ $k->nama_kategori }}">
                        Hapus
                    </button>
                </form>
            </div>
        </td>
    </tr>
    @endforeach
</table>

{{-- ===== SCRIPT ===== --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.btn-hapus-kategori')
        .forEach(function (btn) {

            btn.addEventListener('click', function () {

                const jumlahBarang = parseInt(this.dataset.jumlah);
                const namaKategori = this.dataset.nama;
                const form = this.closest('form');

                // ❌ JIKA MASIH DIPAKAI BARANG
                if (jumlahBarang > 0) {
                    alert(
                        'Kategori "' + namaKategori + '" tidak bisa dihapus.\n' +
                        'Masih digunakan oleh ' + jumlahBarang + ' barang.'
                    );
                    return;
                }

                // ✅ AMAN DIHAPUS
                openConfirmModal(
                    form,
                    'Hapus Kategori',
                    'Kategori "' + namaKategori + '" akan dihapus permanen.'
                );
            });
        });
});
</script>
@endsection
