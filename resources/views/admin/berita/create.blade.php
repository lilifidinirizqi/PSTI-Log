@extends('layouts.admin')

@section('title', 'Tambah Berita')

@section('page-title', 'Tambah Berita')

@section('content')

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">

        <div class="card-header">
            <h3 class="card-title">Form Tambah Berita</h3>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.berita.store') }}" method="POST" enctype="multipart/form-data">

                @csrf

                <!-- Judul Berita -->
                <div class="mb-3">
                    <label class="form-label">Judul Berita</label>
                    <input type="text" name="judul" class="form-control" placeholder="Masukkan judul berita">
                </div>

                <!-- Kategori -->
                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori_id" class="form-select">

                        <option value="">Pilih Kategori</option>

                        @foreach ($kategori as $item)
                            <option value="{{ $item->id }}">
                                {{ $item->nama }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <!-- Isi Berita -->
                <div class="mb-3">
                    <label class="form-label">Isi Berita</label>
                    <textarea name="isi" class="form-control" rows="5" placeholder="Tuliskan isi berita"></textarea>
                </div>

                <!-- Gambar -->
                <div class="mb-3">
                    <label class="form-label">Gambar Berita</label>
                    <input type="file" name="gambar" class="form-control">
                </div>

                <!-- Tombol -->
                <button type="submit" name="status" value="draft" class="btn btn-secondary">
                    <i class="bi bi-file-earmark"></i> Simpan Draft
                </button>

                <button type="submit" name="status" value="published" class="btn btn-primary">
                    <i class="bi bi-send"></i> Terbitkan
                </button>

                <a href="{{ route('admin.berita.index') }}" class="btn btn-light">
                    Kembali
                </a>

                <a href="{{ route('admin.berita.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>

    </div>

@endsection
