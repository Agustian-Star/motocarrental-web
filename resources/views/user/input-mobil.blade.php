<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Detail Mobil</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Remix Icons CSS -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/mobil.css') }}" rel="stylesheet">
    <link href="{{ asset('css/daftarmobil.css') }}" rel="stylesheet">
</head>
<body>
    <header>
        <a href="{{ route('beranda') }}" class="logo"><img src="{{ asset('img/logo.png') }}" alt="Logo"></a>
        <ul class="home" id="nameTag">
            <li>Motocar Rental</li>
        </ul>
        <div class="bx bx-menu" id="menu-icon"></div>
        <ul class="navbar">
            <li><a href="{{ route('beranda') }}">Beranda</a></li>
            <li><a href="{{ route('beranda') }}#tentang-kami">Tentang Kami</a></li>
            <li><a href="{{ route('beranda') }}#daftar-mobil">Daftar Mobil</a></li>
            <li><a href="{{ route('beranda') }}#daftar-motor">Daftar Motor</a></li>
            <li><a href="{{ route('beranda') }}#kontak">Kontak</a></li>
        </ul>
    </header>
    <!-- Section -->
    <section class="py-5">
        <div class="container px-4 px-lg-5 mt-5">
            <div class="row justify-content-center">
                <div class="col-lg-8 mb-5">
                    <div class="card h-100">
                        <!-- Product image -->
                        <img class="card-img-top" src="{{ Storage::url($car->gambar) }}" alt="{{ $car->nama_mobil }}" />
                        <!-- Product details -->
                        <div class="card-body card-body-custom pt-4">
                            <div>
                                <!-- Product name -->
                                <h3 class="fw-bolder text-primary">Deskripsi</h3>
                                <p>{{ $car->deskripsi }}</p>
                                <div class="mobil-info-list border-top pt-4">
                                    <ul class="list-unstyled">
                                        <li>
                                            @if ($car->p3k)
                                                <i class="ri-checkbox-circle-line"></i>
                                                <span>P3K</span>
                                            @else
                                                <i class="ri-close-circle-line text-secondary"></i>
                                                <span>P3K</span>
                                            @endif
                                        </li>
                                        <li>
                                            @if ($car->charger)
                                                <i class="ri-checkbox-circle-line"></i>
                                                <span>CHARGER</span>
                                            @else
                                                <i class="ri-close-circle-line text-secondary"></i>
                                                <span>CHARGER</span>
                                            @endif
                                        </li>
                                        <li>
                                            @if ($car->audio)
                                                <i class="ri-checkbox-circle-line"></i>
                                                <span>AUDIO</span>
                                            @else
                                                <i class="ri-close-circle-line text-secondary"></i>
                                                <span>AUDIO</span>
                                            @endif
                                        </li>
                                        <li>
                                            @if ($car->ac)
                                                <i class="ri-checkbox-circle-line"></i>
                                                <span>AC</span>
                                            @else
                                                <i class="ri-close-circle-line text-secondary"></i>
                                                <span>AC</span>
                                            @endif
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-5">
                    <div class="card">
                        <!-- Product details -->
                        <div class="card-body card-body-custom pt-4">
                            <div class="text-center">
                                <!-- Product name -->
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="fw-bolder">{{ $car->nama_mobil }}</h5>
                                    <div class="rent-price mb-3">
                                        <span style="font-size: 1rem" class="text-primary">Rp.<span id="harga-sewa">{{ number_format($car->harga_sewa) }}</span>/</span>day
                                    </div>
                                </div>
                                <ul class="list-unstyled list-style-group">
                                    <li class="border-bottom p-2 d-flex justify-content-between">
                                        <span>Bahan Bakar</span>
                                        <span style="font-weight: 600">{{ $car->bahan_bakar }}</span>
                                    </li>
                                    <li class="border-bottom p-2 d-flex justify-content-between">
                                        <span>Jumlah Kursi</span>
                                        <span style="font-weight: 600">{{ $car->jumlah_kursi }}</span>
                                    </li>
                                    <li class="border-bottom p-2 d-flex justify-content-between">
                                        <span>Transmisi</span>
                                        <span style="font-weight: 600">{{ $car->transmisi }}</span>
                                    </li>
                                </ul>
                                <!-- Form Input -->
                                <form id="invoiceForm" action="{{ route('invoice.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                    <input type="hidden" name="car" value="{{ $car->id }}">
                                    <div class="form-group mt-3">
                                        <label for="nama_lengkap">Nama Lengkap:</label>
                                        <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" maxlength="255" required>
                                    </div>
                                    <div class="form-group mt-3">
                                        <label for="no_handphone">No Handphone:</label>
                                        <input type="text" class="form-control" id="no_handphone" name="no_handphone" maxlength="20" required>
                                    </div>
                                    <div class="form-group mt-3">
                                        <label for="alamat_lengkap">Alamat Lengkap:</label>
                                        <textarea class="form-control" id="alamat_lengkap" name="alamat_lengkap" rows="5" maxlength="500" required></textarea>
                                    </div>
                                    <div class="form-group mt-3">
                                        <label for="pilih_supir">Pilih Supir:</label>
                                        <select class="form-control" id="pilih_supir" name="pilih_supir" required>
                                            <option value="tanpa_supir">Tanpa Supir</option>
                                            <option value="dengan_supir">Dengan Supir</option>
                                        </select>
                                    </div>
                                    <div class="form-group mt-3">
                                        <label for="harga_sewa">Harga Sewa per Hari (Rp):</label>
                                        <input type="number" class="form-control" id="harga_sewa" name="harga_sewa" min="0" step="0.01" value="{{ $car->harga_sewa }}" required>
                                    </div>
                                    <div class="form-group mt-3">
                                        <label for="durasi_sewa">Durasi Sewa (hari):</label>
                                        <input type="number" class="form-control" id="durasi_sewa" name="durasi_sewa" min="1" value="1" required>
                                    </div>
                                    <div class="form-group mt-3">
                                        <label for="total_harga">Total Harga:</label>
                                        <input type="text" class="form-control" id="total_harga" name="total_harga" readonly>
                                    </div>
                                    <div class="card-footer border-top-0 bg-transparent mt-4">
                                        <div class="text-center">
                                            <button type="submit" class="btn d-flex align-items-center justify-content-center btn-primary mt-auto" style="column-gap: 0.4rem">Sewa Mobil <i class="ri-whatsapp-line"></i></button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Core theme JS -->
    <script src="{{ asset('js/invoice.js') }}"></script>
</body>
</html>
