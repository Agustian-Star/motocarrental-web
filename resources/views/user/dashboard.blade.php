<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Motocar</title>
    <!-- LINK TO CSS -->

    <!-- LINK TO BOX ICONS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link href="{{asset('css/mobil.css')}}" rel="stylesheet" />
    <link rel="stylesheet" href="{{asset('css/daftarmobil.css')}}" />
</head>
<body>
    <!-- Navbar -->
    <header>
        <a href="{{ route('dashboard') }}" class="logo"><img src="{{ asset('img/logo.png') }}" alt="Logo"></a>
        <div class="bx bx-menu" id="menu-icon"></div>
        <ul class="atas">
            <li><a href="#beranda">Beranda</a></li>
            <li><a href="#tentang-kami">Tentang Kami</a></li>
            <li><a href="#daftar-mobil">Daftar Mobil</a></li>
            <li><a href="#daftar-motor">Daftar Motor</a></li>
            <li><a href="#kontak">Kontak</a></li>
            @auth
             <li class="user-info">
            <a href="#" class="dropdown-toggle">{{ auth()->user()->email }}</a>
            <div class="dropdown-content">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-button">Logout</button>
                </form>
              </div>
             </li>
             @endauth
         </ul>
    </header>
        @csrf
    <!-- HOME -->
    <section class="home" id="beranda">
        <div class="home-text">
            <h1>Motocar Rental</h1>
            <span>Teman Setia Perjalanan Anda</span>
            <a href="{{ route('login') }}" class="login-button">Join Now</a>
            @if (Auth::check())
            <div id="welcomeMessage">Selamat datang, {{ Auth::user()->name }}!</div>
        @else
            <div id="welcomeMessage">Selamat datang, tamu!</div>
        @endif
        </div>
        <div class="home-img">
            <img src="{{ asset('img/Pajero.png') }}" alt="Pajero">
        </div>
    </section>
    <section class="tentang-kami" id="tentang-kami">
        <div class="heading">
            <h1>TENTANG KAMI</h1>
            <span>Selamat datang di Motocar Rental, solusi terbaik untuk kebutuhan transportasi Anda. Kami adalah perusahaan penyewaan motor dan mobil yang berdedikasi untuk memberikan layanan terbaik dengan kendaraan berkualitas tinggi dan harga yang kompetitif. Dengan pengalaman bertahun-tahun di industri ini, kami berkomitmen untuk memastikan perjalanan Anda aman, nyaman, dan menyenangkan.</span>
            <div class="video-container">
            <video controls autoplay loop muted>
                <source src="{{ asset('videos/rental.mp4') }}" type="video/mp4">
                Your browser does not support the video tag.
            </video>
        </div>
        </div>
    </section>
    <!-- HEADING DAFTAR MOBIL -->
    <section class="home" id="daftar-mobil">
        <div class="home-text">
            <h1>Daftar Mobil</h1>
            <a href="#">Beranda /</a>
            <a href="#">Daftar Mobil</a>
        </div>
        <div class="home-img">
            <img src="{{ asset('img/daftarmobil.png') }}" alt="daftarmobil">
        </div>
    </section>
    <!-- HEADING ARMADA KAMI -->
    <section class="armada">
        <h1>Armada Kami</h1>
        <p>Kami Menyediakan Berbagai Macam Mobil</p>
    </section>
    <!-- Bagian Mobil -->
    <section class="py-5">
        <div class="container">
            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3">
                @foreach ($cars as $car)
                <div class="col mb-5">
                    <div class="card h-100">
                        <!-- Sale badge-->
                        <div class="badge badge-custom {{ $car->status == 'tersedia' ? 'bg-success' : 'bg-warning' }} text-white position-absolute" style="top: 0; right: 0">
                            {{ $car->status == 'tersedia' ? 'Tersedia' : 'Tidak Tersedia' }}
                        </div>
                        <!-- Product image-->
                        <img class="card-img-top" src="{{ Storage::url($car->gambar) }}" alt="{{ $car->nama_mobil }}" />
                        <!-- Product details-->
                        <div class="card-body card-body-custom pt-4">
                            <div class="text-center">
                                <!-- Product name-->
                                <h5 class="fw-bolder">{{ $car->nama_mobil }}</h5>
                                <!-- Product price-->
                                <div class="rent-price mb-3">
                                    <span class="text-primary">Rp.{{ number_format($car->harga_sewa) }}/</span>day
                                </div>
                                <ul class="list-unstyled list-style-group">
                                    <li class="border-bottom p-2 d-flex justify-content-between">
                                        <span>Bahan bakar</span>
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
                            </div>
                        </div>
                        <!-- Product actions-->
                        <div class="card-footer border-top-0 bg-transparent">
                            <div class="text-center">
                                @if (Auth::check())
                                <a class="btn btn-primary mt-auto" href="{{ route('inputmobil', $car->slug) }}">Sewa Sekarang</a>
                            @else
                                <p>Anda harus <a href="{{ route('login') }}">login</a> terlebih dahulu untuk menyewa mobil ini.</p>
                            @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
      </section>
    <!-- HEADING DAFTAR MOTOR -->
    <section class="home" id="daftar-motor">
        <div class="home-text">
            <h1>Daftar Motor</h1>
            <a href="#">Beranda /</a>
            <a href="#">Daftar Motor</a>
        </div>
        <div class="home-img">
            <img src="{{ asset('img/daftarmotor.png') }}" alt="daftarmotor">
        </div>
    </section>
    <!-- HEADING ARMADA KAMI -->
    <section class="armada">
        <h1>Armada Kami</h1>
        <p>Kami Menyediakan Berbagai Macam Motor</p>
    </section>
    <!-- DAFTAR MOTOR -->
  <section class="py-5">
        <div class="container">
            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3">
                @foreach ($motors as $motors)
                <div class="col mb-5">
                    <div class="card h-100">
                        <!-- Sale badge-->
                        <div class="badge badge-custom {{ $motors->status == 'tersedia' ? 'bg-success' : 'bg-warning' }} text-white position-absolute" style="top: 0; right: 0">
                            {{ $motors->status == 'tersedia' ? 'Tersedia' : 'Tidak Tersedia' }}
                        </div>
                        <!-- Product image-->
                        <img class="card-img-top" src="{{ Storage::url($motors->gambar) }}" alt="{{ $motors->nama_mobil }}" />
                        <!-- Product details-->
                        <div class="card-body card-body-custom pt-4">
                            <div class="text-center">
                                <!-- Product name-->
                                <h5 class="fw-bolder">{{ $motors->nama_motor }}</h5>
                                <!-- Product price-->
                                <div class="rent-price mb-3">
                                    <span class="text-primary">Rp.{{ number_format($motors->harga_sewa) }}/</span>day
                                </div>
                                <ul class="list-unstyled list-style-group">
                                    <li class="border-bottom p-2 d-flex justify-content-between">
                                        <span>Bahan bakar</span>
                                        <span style="font-weight: 600">{{ $motors->bahan_bakar }}</span>
                                    </li>
                                    <li class="border-bottom p-2 d-flex justify-content-between">
                                        <span>Kapasitas Mesin</span>
                                        <span style="font-weight: 600">{{ $motors->kapasitas_mesin }}</span>
                                    </li>
                                    <li class="border-bottom p-2 d-flex justify-content-between">
                                        <span>Transmisi</span>
                                        <span style="font-weight: 600">{{ $motors->transmisi }}</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <!-- Product actions-->
                        <div class="card-footer border-top-0 bg-transparent">
                            <div class="text-center">
                                @if (Auth::check())
                                <a class="btn btn-primary mt-auto" href="{{ route('inputmotor', $motors->slug) }}">Sewa Sekarang</a>
                            @else
                                <p>Anda harus <a href="{{ route('login') }}">login</a> terlebih dahulu untuk menyewa mobil ini.</p>
                            @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    <!-- HEADING KONTAK KAMI -->
    <section class="tentang-kami" id="kontak">
        <div class="heading">
            <h1>KONTAK KAMI</h1>
        </div>
    </section>
    <!-- FORM KONTAK -->
    <div class="container">
        @if (session()->has('message'))
        <div class="alert alert-{{ session()->get('alert-type') }} alert-dismissible fade show" role="alert">
            {{ session()->get('message') }}
        </div>
        @endif
        @if ($errors->any())
                      <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
        <div class="contact-container">
            <div class="contact-form">
                <form action="{{ route('contact.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="nama">Nama</label>
                        <input type="text" class="form-control" id="nama" name="nama" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">No Handphone</label>
                        <input type="tel" class="form-control" id="phone" name="phone" required>
                    </div>
                    <div class="form-group">
                        <label for="pesan">Pesan</label>
                        <textarea class="form-control" id="pesan" name="pesan" rows="6" required></textarea>
                    </div>
                    @auth
                    <button type="submit" class="btn btn-submit">Submit</button>
                     @else
                    <p>Anda harus <a href="{{ route('login') }}">login</a> untuk mengirimkan pesan.</p>
                     @endauth
                </form>
            </div>
            <div class="contact-info">
                <h2>Info Kontak</h2>
                <p>
                    <strong>Alamat:</strong> Jl. Aria Surialaga No.21<br>
                    RT.03/RW.04, Pasir Jaya, Kec. Bogor Bar., Kota Bogor,<br>
                    Jawa Barat 16119, Indonesia
                </p>
                <p><strong>Email:</strong> MotoCarRentals@gmail.com</p>
                <p><strong>Telepon:</strong> +62 821-2229-1240</p>
                <div id="map-container-google-1" class="z-depth-1-half map-container" style="height: 200px">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3963.353248836997!2d106.78319797441526!3d-6.602949264545693!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69c5bb87525791%3A0x1ac8dfe2b4d64f45!2sJl.%20Aria%20Surialaga%20No.21%2C%20RT.02%2FRW.04%2C%20Kp.%20Parung%20Jambu%2C%20Pasirkuda%2C%20Kec.%20Bogor%20Bar.%2C%20Kota%20Bogor%2C%20Jawa%20Barat%2016119!5e0!3m2!1sen!2sid!4v1718453149422!5m2!1sen!2sid"
                    width="300" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                </iframe>
                </div>
            </div>
        </div>
    </div>
    <footer class="py-0 bg-dark text-white-50">
        <div class="container text-center">
            <small>&copy; 2024 Motocar Rental. All Rights Reserved.</small>
        </div>
    </footer>
  <!-- Bootstrap core JS-->

  <!-- Core theme JS-->
  <script src="{{asset('js/scripts.js')}}"></script>
</html>
