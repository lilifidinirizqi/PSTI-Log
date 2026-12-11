<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $table = 'posts';
    protected $fillable = ['pengguna_id', 'kategori_id', 'judul', 'isi', 'gambar', 'format', 'status', 'waktu_publikasi'];
    public function kategori()
    {
        return $this->belongsTo(Category::class, 'kategori_id');
    }

    public function pengguna()
    {
        return $this->belongsTo(User::class, 'pengguna_id');
    }

        public function comments()
    {
        return $this->hasMany(Comment::class, 'post_id');
    }
}

