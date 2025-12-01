<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    use HasFactory;

    # Agar data bisa disimpan
    protected $fillable = ['name', 'email', 'password'];

    // Sembunyikan password saat data dipanggil (keamanan)
    protected $hidden = ['password'];

    function articles(){
        return $this->hasMany(Article::class);
    }
}
