<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;

class MenuController extends Controller
{
    // Fungsi 1: Menampilkan halaman utama
    public function index()
    {
        $daftar_menu = Menu::orderBy('hari_ke', 'asc')->get(); // Diurutkan dari hari 1 ke 30
        return view('home', compact('daftar_menu'));
    }

    // Fungsi 2: Menampilkan halaman formulir
    public function create()
    {
        return view('create');
    }

    // Fungsi 3: Memproses penyimpanan data
    public function store(Request $request)
    {
        // Validasi: Pastikan form tidak kosong saat diklik simpan
        $request->validate([
            'hari_ke' => 'required|numeric',
            'kategori' => 'required',
            'nama_menu' => 'required',
        ]);

        // Menyimpan data ke database
        Menu::create([
            'hari_ke' => $request->hari_ke,
            'kategori' => $request->kategori,
            'nama_menu' => $request->nama_menu,
            'deskripsi' => $request->deskripsi,
        ]);

        // Setelah tersimpan, kembalikan user ke halaman utama
        return redirect('/');
    }
}