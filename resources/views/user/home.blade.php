@extends('layouts.user')

@section('title', 'Beranda | PSTI.Log')

@section('content')

    <main>
        <div class="container">

            <div class="left">
                @if (Auth::check())
                    <a class="profile">
                        <div class="profile-photo">
                            <img
                                src="{{ Auth::user()->foto ? asset('storage/' . Auth::user()->foto) : asset('images/default-profile.jpg') }}">
                        </div>

                        <div class="handle">
                            <h4>{{ Auth::user()->name }}</h4>
                            <p class="text-muted">
                                {{ Auth::user()->email }}
                            </p>
                        </div>
                    </a>
                @else
                    <a class="profile" href="{{ route('login') }}">
                        <div class="profile-photo">
                            <img src="{{ asset('images/default-profile.jpg') }}">
                        </div>
                        <div class="handle">
                            <h4>Selamat Datang!</h4>
                            <p class="text-muted">Login untuk bergabung</p>
                        </div>
                    </a>
                @endif

                @if (Auth::check())
                    <div class="profile-menu">
                        <div class="menu-item" id="profile-menu-button">
                            <span><i class="uil uil-user"></i></span>
                            <h3>Profil Pengguna</h3>
                            <span class="profile-arrow">
                                <i class="uil uil-angle-down"></i>
                            </span>
                        </div>

                        <div class="profile-submenu" id="profile-submenu">
                            <a href="{{ route('profile.edit') }}" class="submenu-item">
                                <i class="uil uil-setting"></i>
                                <span>Pengaturan Profil</span>
                            </a>

                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="submenu-item">
                                    <i class="uil uil-sign-out-alt"></i>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>

                    <label class="btn btn-primary" for="create-post">
                        Buat Postingan
                    </label>
                @endif


            </div>

            <div class="middle">

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="feeds">
                    <h3>Berita Utama</h3>

                    @foreach ($beritaUtama as $berita)
                        <div class="feed">

                            <div class="head">
                                <div class="user">
                                    <div class="profile-photo">
                                        <img
                                            src="{{ $berita->pengguna->foto ? asset('storage/' . $berita->pengguna->foto) : asset('images/default-profile.jpg') }}">
                                    </div>

                                    <div class="info">
                                        <h3>{{ $berita->pengguna->name }}</h3>
                                        <small>Berita Utama</small>
                                    </div>
                                </div>
                            </div>

                            <div class="caption">
                                <h3>{{ $berita->judul }}</h3>
                                <p style="white-space: pre-line;">{{ $berita->isi }}</p>

                                <small class="text-muted">
                                    Kategori: {{ $berita->kategori->nama }}
                                </small>
                            </div>

                            @if ($berita->gambar)
                                <div class="photo">
                                    <img src="{{ asset('storage/' . $berita->gambar) }}">
                                </div>
                            @endif

                            <div class="comment-list">
                                @foreach ($berita->comments as $comment)
                                    <div class="comment-item">
                                        <p>
                                            <b>{{ $comment->pengguna->name }}</b>
                                            {{ $comment->isi }}
                                        </p>

                                        @if (Auth::check() && ($comment->pengguna_id == Auth::id() || Auth::user()->role == 'admin'))
                                            <form action="{{ route('comments.destroy', $comment->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    onclick="return confirm('Yakin ingin menghapus komentar ini?')">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                @endforeach
                            </div>

                            @if (Auth::check())
                                <form action="{{ route('comments.store') }}" method="POST">
                                    @csrf

                                    <input type="hidden" name="post_id" value="{{ $berita->id }}">

                                    <input type="text" name="isi" placeholder="Tulis komentar..." required>

                                    <button type="submit">Kirim</button>
                                </form>
                            @else
                                <a href="{{ route('login') }}">Login untuk berkomentar</a>
                            @endif

                            <div class="comments text-muted">
                                Dipublikasikan {{ $berita->created_at->diffForHumans() }}
                            </div>

                        </div>
                    @endforeach
                </div>

                @if (Auth::check())

                    <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data"
                        class="create-post">
                        @csrf

                        <div class="profile-photo">
                            <img
                                src="{{ Auth::user()->foto ? asset('storage/' . Auth::user()->foto) : asset('user-assets/images/profile.jpg') }}">
                        </div>

                        <textarea name="isi" placeholder="Apa yang sedang terjadi di kampus?" id="create-post" rows="3"></textarea>

                        <select name="kategori_id" class="kategori-select" required>
                            <option value="">Pilih Kategori</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">
                                    {{ $category->nama }}
                                </option>
                            @endforeach
                        </select>

                        <input type="file" name="gambar" accept="image/*">

                        <input type="submit" value="Posting" class="btn btn-primary">
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">
                        Login untuk membuat postingan
                    </a>

                @endif

                <div class="feeds">
                    @foreach ($posts as $post)
                        <div class="feed">
                            <div class="head">
                                <div class="user">
                                    <div class="profile-photo">
                                        <img
                                            src="{{ $post->pengguna->foto
                                                ? asset('storage/' . $post->pengguna->foto)
                                                : asset('user-assets/images/profile-13.jpg') }}">
                                    </div>

                                    <div class="info">
                                        <h3>{{ $post->pengguna->name }}</h3>
                                        <small>UPI Kampus Purwakarta</small>
                                    </div>
                                </div>

                                @if (Auth::check() && $post->pengguna_id == Auth::id())
                                    <form action="{{ route('posts.destroy', $post->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            onclick="return confirm('Yakin ingin menghapus postingan ini?')">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>

                            @if ($post->gambar)
                                <div class="photo">
                                    <img src="{{ asset('storage/' . $post->gambar) }}">
                                </div>
                            @endif

                            <div class="action-buttons">
                                <div class="interaction-buttons">
                                    <span><i class="uil uil-comment-dots"></i></span>
                                </div>
                            </div>

                            <div class="caption">
                                <p>
                                    <b>{{ $post->pengguna->name }}</b>
                                    <span style="white-space: pre-line;">{{ $post->isi }}</span>
                                </p>
                                <small class="text-muted">
                                    Kategori: {{ $post->kategori->nama }}
                                </small>
                            </div>

                            <div class="comment-list">
                                @foreach ($post->comments as $comment)
                                    <div class="comment-item">
                                        <p>
                                            <b>{{ $comment->pengguna->name }}</b>
                                            {{ $comment->isi }}
                                        </p>

                                        @if (Auth::check() && ($comment->pengguna_id == Auth::id() || Auth::user()->role == 'admin'))
                                            <form action="{{ route('comments.destroy', $comment->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    onclick="return confirm('Yakin ingin menghapus komentar ini?')">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                @endforeach
                            </div>

                            @if (Auth::check())
                                <form action="{{ route('comments.store') }}" method="POST">
                                    @csrf

                                    <input type="hidden" name="post_id" value="{{ $post->id }}">

                                    <input type="text" name="isi" placeholder="Tulis komentar..." required>

                                    <button type="submit">Kirim</button>
                                </form>
                            @else
                                <a href="{{ route('login') }}">Login untuk berkomentar</a>
                            @endif

                            <div class="comments text-muted">
                                Dipublikasikan {{ $post->created_at->diffForHumans() }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="right">
                <div class="announcements">
                    <div class="heading">
                        <h4>Pengumuman Kampus</h4>
                    </div>

                    <div class="announcement">
                        <div class="info">
                            <h5>Informasi Akademik</h5>
                            <p class="text-muted">
                                Informasi terbaru seputar kegiatan akademik kampus.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="campus-agenda">
                    <div class="heading">
                        <h4>Agenda Kegiatan</h4>
                    </div>

                    <div class="agenda-item">
                        <h5>Diskusi Mahasiswa</h5>
                        <p class="text-muted">
                            Kegiatan diskusi dan kolaborasi mahasiswa.
                        </p>
                    </div>
                </div>

                <div class="about-psti">
                    <div class="heading">
                        <h4>Tentang PSTI.Log</h4>
                    </div>

                    <div class="about-content">
                        <h5>Media Informasi Digital Kampus</h5>
                        <p class="text-muted">
                            PSTI.Log merupakan media informasi digital yang menjadi ruang
                            berbagi berita, opini, dan kreativitas mahasiswa.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </main>

@endsection
