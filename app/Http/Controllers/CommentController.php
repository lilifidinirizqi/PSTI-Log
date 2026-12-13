<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;

class CommentController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'isi' => 'required',
            'post_id' => 'required|exists:posts,id',
        ]);
        
        Comment::create([
            'pengguna_id' => auth()->id(),
            'post_id' => $request->post_id,
            'isi' => $request->isi,
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Komentar berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $comment = Comment::findOrFail($id);

        if (
            $comment->pengguna_id == auth()->id() ||
            auth()->user()->role == 'admin'
        ) {
            $comment->delete();

            return redirect()->route('dashboard')
                ->with('success', 'Komentar berhasil dihapus!');
        }

        abort(403, 'Kamu tidak memiliki izin menghapus komentar ini.');
    }
}
