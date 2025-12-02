@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                Form Edit Data Motor
            </div>
            <div class="card-body">
                <form action="{{ route('admin.motors.updateData', ['motorId' => $motors->id]) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <img src="{{ Storage::url($motors->gambar) }}" class="img-fluid" alt="{{ $motors->nama_motor }}">
                    </div>
                    <div class="form-group">
                        <label for="nama_motor">Nama Motor</label>
                        <input type="text" name="nama_motor" class="form-control" value="{{ old('nama_motor', $motors->nama_motor) }}">
                    </div>

                    <div class="form-group">
                        <label for="harga_sewa">Harga Sewa</label>
                        <input type="text" name="harga_sewa" class="form-control" value="{{ old('harga_sewa', $motors->harga_sewa) }}">
                    </div>
                    <div class="form-group">
                        <label for="bahan_bakar">Kapasitas Mesin</label>
                        <input type="text" name="bahan_bakar" class="form-control" value="{{ old('bahan_bakar', $motors->bahan_bakar) }}">
                    </div>
                    <div class="form-group">
                        <label for="transmisi">Transmisi</label>
                        <select name="transmisi" id="transmisi" class="form-control">
                            <option value="manual" {{ $motors->transmisi === 'manual' ? 'selected' : '' }}>Manual</option>
                            <option value="otomatis" {{ $motors->transmisi === 'otomatis' ? 'selected' : '' }}>Otomatis</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="status">Status</label>
                        <select name="status" id="status" class="form-control">
                            <option value="tersedia" {{ $motors->status === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                            <option value="tidak tersedia" {{ $motors->status === 'tidak tersedia' ? 'selected' : '' }}>Tidak Tersedia</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" id="deskripsi" rows="5">{{ old('deskripsi', $motors->deskripsi) }}</textarea>
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                Form Edit Gambar
            </div>
            <div class="card-body">
                <form action="{{ route('admin.motors.updateImage', ['motorId' => $motors->id]) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <img src="{{ Storage::url($motors->gambar) }}" class="img-fluid" alt="{{ $motors->nama_motor }}">
                    </div>
                    <div class="form-group">
                        <label for="gambar">Gambar</label>
                        <input type="file" class="form-control" name="gambar">
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
