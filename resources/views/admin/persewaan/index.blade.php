    @extends('layouts.admin')

    @section('title','Data Persewaan')

    @section('content')
    <h2>Data Persewaan</h2>

    <a href="/admin/persewaan/create" class="btn btn-add">
        + Tambah Persewaan
    </a>

    <br><br>
    @if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
    @endif

    @if(session('error'))
    <p style="color:red">{{ session('error') }}</p>
    @endif


    <table class="table">
        <tr>
            <th>No</th>
            <th>Nama Penyewa</th>
            <th>Barang Disewa</th>
            <th>Total Harga</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        @foreach($persewaan as $p)
        <tr>
            <td>{{ $loop->iteration }}</td>

            <td>{{ $p->nama_penyewa }}</td>

            <td>
                @foreach($p->details as $d)
                {{ $d->barang->nama_barang ?? '-' }}
                ({{ $d->qty }})<br>
                @endforeach
            </td>

            <td>Rp {{ number_format($p->total_harga) }}</td>

            <td>{{ $p->status }}</td>

            <td>
                <div class="action">
                    <a href="/admin/persewaan/{{ $p->id }}" class="btn btn-edit">
                        Detail
                    </a>
                </div>
            </td>
        </tr>
        @endforeach
    </table>
    @endsection