<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\User;
use App\Models\Category;

class AdminController extends Controller
{
    public function index()
    {
        $totalBerita = Post::count();

        $beritaPending = Post::where('status', 'pending')->count();

        $totalPengguna = User::count();

        return view('admin.dashboard', compact(
            'totalBerita',
            'beritaPending',
            'totalPengguna'
        ));
    }

    public function berita(Request $request)
    {
        $query = Post::with(['pengguna', 'kategori']);

        if ($request->has('cari')) {
            $query->where('judul', 'like', '%' . $request->cari . '%');
        }

        $berita = $query->latest()->get();

        return view('admin.berita.index', compact('berita'));
    }

    public function create()
    {
        $kategori = Category::all();

        return view('admin.berita.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'kategori_id' => 'required|exists:categories,id',
            'isi' => 'required',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $gambar = null;

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar')->store('posts', 'public');
        }

        Post::create([
            'pengguna_id' => auth()->id(),
            'kategori_id' => $request->kategori_id,
            'judul' => $request->judul,
            'isi' => $request->isi,
            'gambar' => $gambar,
            'format' => 'long_article',
            'status' => 'published',
            'waktu_publikasi' => now(),
        ]);

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $berita = Post::findOrFail($id);
        $kategori = Category::all();

        return view('admin.berita.edit', compact('berita', 'kategori'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required',
            'kategori_id' => 'required|exists:categories,id',
            'isi' => 'required',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $berita = Post::findOrFail($id);

        $gambar = $berita->gambar;

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar')->store('posts', 'public');
        }

        $berita->update([
            'judul' => $request->judul,
            'kategori_id' => $request->kategori_id,
            'isi' => $request->isi,
            'gambar' => $gambar,
        ]);

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $berita = Post::findOrFail($id);

        $berita->delete();

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita berhasil dihapus!');
    }
}
