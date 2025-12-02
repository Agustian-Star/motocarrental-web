@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <!-- Judul Halaman -->
    <h1 class="mt-4">Dashboard Admin - Motocar Rental</h1>

    <!-- Breadcrumb -->
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Overview</li>
    </ol>

    <!-- Pesan Selamat Datang -->
    <div class="alert alert-info" role="alert">
        Selamat datang di halaman dashboard, Admin!
    </div>

    <!-- Content lainnya -->
    <div class="row">
        <!-- Konten seperti card informasi, grafik, tabel, dll. -->
    </div>
</div>
@endsection
