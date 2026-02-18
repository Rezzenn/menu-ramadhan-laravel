<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    // Mengizinkan 4 kolom ini diisi melalui form web
    protected $fillable = ['hari_ke', 'kategori', 'nama_menu', 'deskripsi'];
}