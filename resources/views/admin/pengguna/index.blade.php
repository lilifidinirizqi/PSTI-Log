@extends('layouts.admin')

@section('page-title', 'Kelola Pengguna')

@section('content')

    <div class="card">

        <div class="card-header">
            <h3 class="card-title">Daftar Pengguna PSTI.Log</h3>
        </div>

        <div class="card-body">

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form action="{{ route('admin.pengguna.index') }}" method="GET" class="mb-3">
                <div class="input-group">
                    <input type="text" name="cari" class="form-control" placeholder="Cari nama atau email pengguna..."
                        value="{{ request('cari') }}">

                    <button type="submit" class="btn btn-primary">
                        Cari
                    </button>
                </div>
            </form>

            <table class="table table-bordered table-striped">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Tanggal Bergabung</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pengguna as $user)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if ($user->role === 'admin')
                                    <span class="badge bg-primary">Admin</span>
                                @else
                                    <form action="{{ route('admin.pengguna.updateRole', $user->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <div class="input-group">
                                            <select name="role" class="form-select">
                                                <option value="user" selected>Mahasiswa</option>
                                                <option value="admin">Admin</option>
                                            </select>

                                            <button type="submit" class="btn btn-primary">
                                                Simpan
                                            </button>
                                        </div>
                                    </form>
                                @endif
                            </td>

                            <td>
                                @if ($user->role === 'user')
                                    <form action="{{ route('admin.pengguna.destroy', $user->id) }}" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus akun pengguna ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted">Dilindungi</span>
                                @endif
                            </td>
                            
                            <td>{{ $user->created_at->format('d-m-Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                Belum ada pengguna.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>

    </div>

@endsection
