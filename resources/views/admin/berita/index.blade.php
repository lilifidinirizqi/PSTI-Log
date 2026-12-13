@extends('layouts.admin')

@section('title', 'Kelola Berita')

@section('page-title', 'Kelola Berita')

@section('content')

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">

        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title">Daftar Berita PSTI.Log</h3>

            <a href="{{ route('admin.berita.create') }}" class="btn btn-primary ms-auto">
                <i class="bi bi-plus-circle"></i> Tambah Berita
            </a>
        </div>

        <div class="card-header">
            <form action="{{ route('admin.berita.index') }}" method="GET">
                <div class="input-group">
                    <input type="text" name="cari" class="form-control" placeholder="Cari judul berita...">

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Cari
                    </button>
                </div>
            </form>
        </div>

        <div class="card-body">

            <table class="table table-bordered table-striped">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Tanggal Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($berita as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->judul }}</td>
                            <td>{{ $item->pengguna->name }}</td>
                            <td>{{ $item->kategori->nama }}</td>
                            <td>{{ $item->status }}</td>
                            <td>{{ $item->created_at->format('d-m-Y') }}</td>
                            <td>
                                <a href="{{ route('admin.berita.edit', $item->id) }}" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>

                                @if ($item->status === 'draft' && $item->format === 'long_article')
                                    <form action="{{ route('admin.berita.publish', $item->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="btn btn-success btn-sm"
                                            onclick="return confirm('Yakin ingin menerbitkan berita ini?')">
                                            <i class="bi bi-send"></i> Terbitkan
                                        </button>
                                    </form>
                                @endif

                                <form action="{{ route('admin.berita.destroy', $item->id) }}" method="POST"
                                    class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin ingin menghapus berita ini?')">

                                        <i class="bi bi-trash"></i> Hapus

                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada berita.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>

    </div>

@endsection
