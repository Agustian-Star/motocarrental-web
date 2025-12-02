@extends('layouts.admin')

@section('content')
<div class="container">
    <h1>Daftar Pesanan</h1>
    {{-- Tampilkan alert jika invoice baru berhasil dibuat --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Pelanggan</th>
                <th>Nomor Handphone</th>
                <th>Alamat Lengkap</th>
                <th>Nama Kendaraan</th>
                <th>Driver</th>
                <th>Durasi</th>
                <th>Total Harga</th>
                <th>Aksi</th> {{-- Tambah kolom aksi untuk tautan ke detail invoice --}}
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->nama_lengkap }}</td>
                    <td>{{ $order->no_handphone }}</td>
                    <td>{{ $order->alamat_lengkap }}</td>
                    <td>{{ $order->car->nama_mobil }}</td>
                    <td>{{ $order->pilih_supir === 'dengan_supir' ? 'Yes' : 'No' }}</td>
                    <td>{{ $order->durasi_sewa }} hari</td>
                    <td>Rp. {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                    <td><a href="{{ route('invoice.show', ['id' => $order->id, 'output' => 'pdf']) }}" class="btn btn-sm btn-primary">Lihat Invoice</a></td> {{-- Tautan ke detail invoice --}}
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">Data Kosong</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
