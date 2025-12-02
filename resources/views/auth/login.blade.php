<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>MotoCar Rentals</title>
    <link rel="stylesheet" href="{{ asset('css/logreg.css') }}" />
  </head>
  <body>
    <main>
      <div class="box">
        <div class="inner-box">
          <div class="forms-wrap">
            <form action="{{ route('login') }}" autocomplete="off" class="sign-in-form" method="POST" onsubmit="return validateForm()">
               @csrf
              <div class="logo">
                <img src="./img/logo.png" alt="MotoCar Rentals" />
                <h4>MotoCar Rentals</h4>
              </div>
              <div class="heading">
                <h2>Selamat Datang</h2>
                <h6>Belum Punya Akun?</h6>
                <a href="#" class="toggle">Sign up</a>
              </div>
                   <div class="user-data">
                    <h3></h3>
                    <ul>
                    @if(auth()->check() && auth()->user()->usertype == 'admin')
                        @foreach($data as $user)
                            <li>{{ $user->name }} - {{ $user->email }}</li>
                        @endforeach
                    @endif
                    </ul>
                  </div>
              <div class="actual-form">
                <div class="input-wrap">
                  <input
                  type="text"
                  minlength="4"
                  class="input-field"
                  autocomplete="off"
                  required
                  pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}"
                  name="email"
                  oninvalid="this.setCustomValidity('Masukkan email yang valid')"
                  oninput="this.setCustomValidity('')"
                  />
                  <label>Email</label>
                </div>
                <div class="input-wrap">
                  <input
                  type="password"
                  minlength="8"
                  class="input-field"
                  autocomplete="off"
                  required
                  name="password"
                  oninvalid="this.setCustomValidity('Password harus memiliki setidaknya 8 karakter')"
                  oninput="this.setCustomValidity('')"/>
                  <label>Password</label>
                </div>
                <input type="submit" value="Sign In" class="sign-btn" />
                <p class="text">
                  <a href="{{route('password.email')}}">Lupa Password?</a>
                </p>
              </div>
            </form>
            <form action="{{ route('register')}}" autocomplete="off" class="sign-up-form" method="POST" onsubmit="return validateForm()">
              @csrf
              <div class="logo">
                <img src="./img/logo.png" alt="MotoCar Rentals" />
                <h4>MotoCar Rentals</h4>
              </div>
              <div class="heading">
                <h2>Selamat Datang</h2>
                <h6>Sudah Punya Akun?</h6>
                <a href="#" class="toggle">Sign in</a>
              </div>

              <div class="actual-form">
                <div class="input-wrap">
                  <input
                  type="text"
                  minlength="4"
                  class="input-field"
                  autocomplete="off"
                  required
                  name="name"
                  id="name"
                  />
                  <label>Name</label>
                </div>

                <div class="input-wrap">
                  <input
                  type="email"
                  class="input-field"
                  autocomplete="off"
                  required
                  pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}"
                  name="email"
                  id="email"
                  />
                  <label>Email</label>
                </div>

                <div class="input-wrap">
                  <input
                  type="password"
                  minlength="6"
                  class="input-field"
                  autocomplete="off"
                  required
                  name="password"
                  id="password"
                  />
                  <label>Password</label>
                </div>
                <div class="input-wrap">
                  <input
                  type="password"
                  minlength="6"
                  class="input-field"
                  autocomplete="off"
                  required
                  name="password_confirmation"
                  id="confirm_password"
                  />
                  <label>confirm Password</label>
                </div>
                <input type="submit" value="Sign Up" class="sign-btn" />
              </div>
            </form>
          </div>
          <div class="carousel">
            <div class="images-wrapper">
              <img src="./img/img1.png" class="image img-1 show" alt="" />
              <img src="./img/img2.png" class="image img-2" alt="" />
              <img src="./img/img3.jpg" class="image img-3" alt="" />
            </div>
            <div class="text-slider">
              <div class="text-wrap">
                <div class="text-group">
                  <h2>Pilihan Tepat untuk Setiap Perjalanan</h2>
                  <h2>Mobilitas Tanpa Batas</h2>
                  <h2>Sewa Kendaraan, Jelajahi Lebih</h2>
                </div>
              </div>
              @if(session('message'))
              <div class="alert alert-success">
                  {{ session('message') }}
              </div>
              @endif
              <div class="bullets">
                <span class="active" data-value="1"></span>
                <span data-value="2"></span>
                <span data-value="3"></span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
    <!-- Javascript file -->
    <script src="{{ asset('js/app.js') }}"></script>
  </body>
</html>

