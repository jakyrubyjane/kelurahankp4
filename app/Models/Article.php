<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    // Tambahkan jika tidak ada
    protected $fillable = ['title', 'content', 'image', 'youtube_link'];

    // Tambahkan ini kalau kamu tidak override sebelumnya
    public function getRouteKeyName()
    {
        return 'id'; // Pastikan ini
    }
}
