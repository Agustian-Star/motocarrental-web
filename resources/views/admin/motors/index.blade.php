@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <a href="{{ route('admin.motors.index') }}" class="btn btn-primary">Daftar Motor</a>
        <a href="{{ route('admin.motors.create') }}" class="btn btn-primary">Tambah Data</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Motor</th>
                        <th>Gambar Motor</th>
                        <th>Harga Motor</th>
                        <th>Status Motor</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($motors as $motor)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $motor->nama_motor }}</td>
                        <td>
                            <img src="{{ Storage::url($motor->gambar) }}" width="200" alt="{{ $motor->nama_motor }}">
                        </td>
                        <td>{{ $motor->harga_sewa }}</td>
                        <td>{{ $motor->status }}</td>
                        <td>
                            <a href="{{ route('admin.motors.edit', $motor->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form onclick="return confirm('Anda yakin data dihapus?')" class="d-inline" action="{{route ('admin.motors.destroy', $motor->id)}}" method='post'>
                            @csrf
                            @method('delete')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Data Kosong</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
