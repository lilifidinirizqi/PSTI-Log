@extends('layouts.admin')

@section('page-title', 'Tambah Kategori')

@section('content')

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Form Tambah Kategori</h3>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.kategori.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Kategori</label>
                    <input type="text" name="nama" class="form-control"
                        placeholder="Masukkan nama kategori">
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3"
                        placeholder="Masukkan deskripsi kategori"></textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan
                </button>

                <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </form>
        </div>
    </div>

@endsection