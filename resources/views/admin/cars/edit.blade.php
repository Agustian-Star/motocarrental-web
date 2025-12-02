@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                Form Edit Data Mobil
            </div>
            <div class="card-body">
                <form action="{{ route('admin.cars.updateData', ['id' => $car->id]) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <img src="{{ Storage::url($car->gambar) }}" class="img-fluid" alt="{{ $car->nama_mobil }}">
                    </div>
                    <div class="form-group">
                        <label for="nama_mobil">Nama Mobil</label>
                        <input type="text" name="nama_mobil" class="form-control" value="{{ old('nama_mobil', $car->nama_mobil) }}">
                    </div>

                    <div class="form-group">
                        <label for="harga_sewa">Harga Sewa</label>
                        <input type="text" name="harga_sewa" class="form-control" value="{{ old('harga_sewa', $car->harga_sewa) }}">
                    </div>

                    <div class="form-group">
                        <label for="bahan_bakar">Bahan Bakar</label>
                        <input type="text" name="bahan_bakar" class="form-control" value="{{ old('bahan_bakar', $car->bahan_bakar) }}">
                    </div>

                    <div class="form-group">
                        <label for="jumlah_kursi">Jumlah Kursi</label>
                        <input type="text" name="jumlah_kursi" class="form-control" value="{{ old('jumlah_kursi', $car->jumlah_kursi) }}">
                    </div>

                    <div class="form-group">
                        <label for="transmisi">Transmisi</label>
                        <select name="transmisi" id="transmisi" class="form-control">
                            <option value="manual" {{ $car->transmisi === 'manual' ? 'selected' : '' }}>Manual</option>
                            <option value="otomatis" {{ $car->transmisi === 'otomatis' ? 'selected' : '' }}>Otomatis</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="status">Status</label>
                        <select name="status" id="status" class="form-control">
                            <option value="tersedia" {{ $car->status === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                            <option value="tidak tersedia" {{ $car->status === 'tidak tersedia' ? 'selected' : '' }}>Tidak Tersedia</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" id="deskripsi" rows="5">{{ old('deskripsi', $car->deskripsi) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="p3k">P3K</label>
                        <select name="p3k" id="p3k" class="form-control">
                            <option value="1" {{ $car->p3k === 1 ? 'selected' : '' }}>Tersedia</option>
                            <option value="0" {{ $car->p3k === 0 ? 'selected' : '' }}>Tidak Tersedia</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="audio">Audio</label>
                        <select name="audio" id="audio" class="form-control">
                            <option value="1" {{ $car->audio === 1 ? 'selected' : '' }}>Tersedia</option>
                            <option value="0" {{ $car->audio === 0 ? 'selected' : '' }}>Tidak Tersedia</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="charger">Charger</label>
                        <select name="charger" id="charger" class="form-control">
                            <option value="1" {{ $car->charger === 1 ? 'selected' : '' }}>Tersedia</option>
                            <option value="0" {{ $car->charger === 0 ? 'selected' : '' }}>Tidak Tersedia</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="ac">AC</label>
                        <select name="ac" id="ac" class="form-control">
                            <option value="1" {{ $car->ac === 1 ? 'selected' : '' }}>Tersedia</option>
                            <option value="0" {{ $car->ac === 0 ? 'selected' : '' }}>Tidak Tersedia</option>
                        </select>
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
                 <form action="{{ route('admin.cars.updateImage', ['id' => $car->id]) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <img src="{{ Storage::url($car->gambar) }}" class="img-fluid" alt="">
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
