@extends('layouts.user')

@section('title', 'Profil Pengguna | PSTI.Log')

@section('page-title', 'Profil Admin')


@section('content')

    <div class="container">
        <div class="profile-header">
            <h2>Pengaturan Profil</h2>
            <p>Kelola informasi akun PSTI.Log kamu.</p>
        </div>

<div class="profile-layout">

    <div class="profile-info-card">
        <div class="profile-photo">
            <img
                src="{{ $user->foto ? asset('storage/' . $user->foto) : asset('user-assets/images/profile.jpg') }}"
                alt="Foto Profil"
            >
        </div>

        <h3>{{ $user->name }}</h3>
        <p>{{ $user->email }}</p>
        <span>Pengguna PSTI.Log</span>
    </div>

    <div class="profile-card">
        <h3>Informasi Profil</h3>
            <p>Perbarui nama, email, dan foto profil akunmu.</p>

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PATCH')

                <div class="mb-3">
                    <label for="name">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                    @error('name')
                        <p>{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                    @error('email')
                        <p>{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="foto">Foto Profil</label>

                    <input type="file" id="foto" name="foto" accept="image/*">

                    @error('foto')
                        <p>{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit">Simpan Perubahan</button>
            </form>
        </div>
    </div>

@endsection
