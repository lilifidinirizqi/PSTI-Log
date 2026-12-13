<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $table = 'comments';

    protected $fillable = ['pengguna_id', 'post_id', 'isi'];

    public function pengguna()
    {
        return $this->belongsTo(User::class, 'pengguna_id');
    }

    public function post()
    {
        return $this->belongsTo(Post::class, 'post_id');
    }
}