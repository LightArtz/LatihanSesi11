<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Hash; // Wajib import ini untuk enkripsi password

use App;

use App\Models\Author;

use App\Models\Article; 

class ArticleController extends Controller
{
    function home(){
        return view('home');
    }

    // REGISTRASI
    function authorForm($lang = 'en'){
        App::setLocale($lang);
        return view('authorForm');
    }

    function authorProcess(Request $request){
        // Validasi sederhana
        $request->validate([
            'email' => 'required|email|unique:authors,email',
            'password' => 'required'
        ]);

        $author = new Author();
        $author->name = $request->name;
        $author->email = $request->email;

        // Password wajib di-hash (enkripsi)
        $author->password = Hash::make($request->password);

        $author->save();

        return redirect('/login')->with('success', 'Registrasi berhasil! Silakan Login.');
    }

    // LOGIN
    function showLogin(){
        return view('login');
    }

    function processLogin(Request $request){
        // Cari author berdasarkan email
        $author = Author::where('email', $request->email)->first();

        // Cek apakah author ketemu DAN passwordnya cocok
        if($author && Hash::check($request->password, $author->password)){
            // Jika sukses (ada author dan password cocok), simpan data author ke session
            session(['author' => $author]);
            return redirect('/home');
        }

        // Gagal jika email atau password salah
        return redirect('/login')->with('error', 'Email atau Password salah!');
    }

    // LOGOUT
    function logout(){
        session()->forget('author'); // Hapus session
        return redirect('/login');
    }

    // ARTIKEL (Halaman yang diproteksi)
    function articleForm(){
        return view('articleForm');
    }

    function articleProcess(Request $request){
        $article = new Article();
        $article->title = $request->title;
        $article->articleContent = $request->articleContent;
        // Ambil ID otomatis dari user yang sedang login
        $article->author_id = session('author')->id; 
        $article->save();

        return redirect('/home')->with('success', 'Artikel berhasil diposting!');
    }

    // Kode di bawah tidak akan saya gunakan
    // function createSession(){
    //     session(['author' => 'dipa']);

    //     return 'Session created';
    // }

    // function readSession(){
    //     return view('readSession');
    // }

    // function deleteSession(){
    //     session()->forget('author');

    //     return 'Session deleted';
    // }

    // function flashSession(){
    //     session()->flash('author','Dipa');

    //     return 'Flash session created';
    // }
}
