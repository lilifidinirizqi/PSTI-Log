<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'isi' => 'required',
            'kategori_id' => 'required|exists:categories,id',
            'judul' => 'nullable',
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
            'format' => 'quick_post',
            'status' => 'published',
        ]);

        return redirect()->route('dashboard')->with('success', 'Postingan berhasil dibuat!');
    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);

        if ($post->pengguna_id == auth()->id()) {
            $post->delete();

            return redirect()->route('dashboard')
                ->with('success', 'Postingan berhasil dihapus!');
        }

        abort(403, 'Kamu tidak memiliki izin menghapus postingan ini.');
    }
}
