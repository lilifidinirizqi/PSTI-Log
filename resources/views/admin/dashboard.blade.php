@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')

    <div class="row">

        <!-- Total Berita -->
        <div class="col-lg-6 col-12">
            <div class="small-box text-bg-primary">
                <div class="inner">
                    <h3>{{ $totalBerita }}</h3>
                    <p>Total Berita</p>
                </div>
                <div class="small-box-icon">
                    <i class="bi bi-newspaper"></i>
                </div>
            </div>
        </div>

        <!-- Berita Draft -->
        <div class="col-lg-6 col-12">
            <div class="small-box text-bg-warning">
                <div class="inner">
                    <h3>{{ $beritaDraft }}</h3>
                    <p>Berita Draft</p>
                </div>
                <div class="small-box-icon">
                    <i class="bi bi-file-earmark"></i>
                </div>
            </div>
        </div>

        <!-- Berita Terbit -->
        <div class="col-lg-6 col-12">
            <div class="small-box text-bg-success">
                <div class="inner">
                    <h3>{{ $beritaTerbit }}</h3>
                    <p>Berita Terbit</p>
                </div>
                <div class="small-box-icon">
                    <i class="bi bi-newspaper"></i>
                </div>
            </div>
        </div>

        <!-- Total Pengguna -->
        <div class="col-lg-6 col-12">
            <div class="small-box text-bg-success">
                <div class="inner">
                    <h3>{{ $totalPengguna }}</h3>
                    <p>Total Pengguna</p>
                </div>
                <div class="small-box-icon">
                    <i class="bi bi-people"></i>
                </div>
            </div>
        </div>

    </div>

@endsection
