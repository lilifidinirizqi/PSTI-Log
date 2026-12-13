@extends('layouts.admin')

@section('title', 'Edit Berita')

@section('page-title', 'Edit Berita')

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
            <h3 class="card-title">Ubah Berita</h3>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.berita.update', $berita->id) }}" method="POST" enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Judul Berita</label>

                    <input type="text" name="judul" class="form-control" value="{{ $berita->judul }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>

                    <select name="kategori_id" class="form-select" required>
                        @foreach ($kategori as $item)
                            <option value="{{ $item->id }}" {{ $berita->kategori_id == $item->id ? 'selected' : '' }}>
                                {{ $item->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Isi Berita</label>

                    <textarea name="isi" class="form-control" rows="6" required>{{ $berita->isi }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar Berita</label>

                    @if ($berita->gambar)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $berita->gambar) }}" width="150" alt="Gambar berita">
                        </div>
                    @endif

                    <input type="file" name="gambar" class="form-control">
                    <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>

                    <a href="{{ route('admin.berita.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>
        </div>
    </div>

@endsection