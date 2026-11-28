<?php
// Namespace ini menempatkan controller ke dalam paket App\Http\Controllers.
namespace App\Http\Controllers;
// Mengimpor model Post untuk mengakses dan mengubah data postingan.
use App\Models\Post;
// Mengimpor Inertia untuk merender komponen halaman frontend.
use Inertia\Inertia;
// Mengimpor Request untuk menerima dan memvalidasi data dari pengguna.
use Illuminate\Http\Request;
// Mengimpor Redirect untuk mengarahkan pengguna beserta pesan notifikasi.
use Illuminate\Support\Facades\Redirect;
// Mendefinisikan class PostController sebagai pengelola seluruh proses postingan.
class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // Menangani permintaan untuk menampilkan daftar semua postingan.
    public function index()
    {
        // Mengambil semua data postingan dari database, diurutkan dari yang terbaru.
        $posts = Post::latest()->get();
        // Merender halaman Post/Index dan mengirimkan data postingan ke frontend.
        return Inertia::render('Post/Index', [
            'posts' => $posts,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    // Menangani permintaan untuk menampilkan form penambahan postingan.
    public function create()
    {
        // Merender halaman Post/Create untuk memasukkan data postingan baru.
        return Inertia::render('Post/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    // Menangani penyimpanan postingan baru dari data form.
    public function store(Request $request)
    {
        // Memastikan judul dan isi postingan wajib diisi.
        $request->validate([
            'title'   => 'required',
            'content' => 'required',
        ]);
        // Membuat postingan baru pada database menggunakan data yang sudah valid.
        $post = Post::create([
            'title'   => $request->title,
            'content' => $request->content,
        ]);
        // Mengecek apakah postingan berhasil dibuat.
        if ($post) {
            // Mengarahkan pengguna ke daftar postingan dan menampilkan pesan sukses.
            return Redirect::route('posts.index')
                ->with('message', 'Data Berhasil Disimpan!');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    // Menangani permintaan untuk menampilkan form edit berdasarkan ID postingan.
    public function edit($id)
    {
        // Mencari postingan berdasarkan ID atau menampilkan error jika tidak ditemukan.
        $post = Post::findOrFail($id);
        // Merender halaman Post/Edit dan mengirimkan data postingan yang akan diedit.
        return Inertia::render('Post/Edit', [
            'post' => $post,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    // Menangani pembaruan data postingan berdasarkan ID.
    public function update(Request $request, $id)
    {
        // Memastikan judul dan isi postingan yang diperbarui tetap wajib diisi.
        $request->validate([
            'title'   => 'required',
            'content' => 'required',
        ]);
        // Mencari postingan yang akan diperbarui atau menampilkan error jika tidak ada.
        $post = Post::findOrFail($id);
        // Memperbarui judul dan isi postingan pada database.
        $post->update([
            'title'   => $request->title,
            'content' => $request->content,
        ]);
        // Mengarahkan pengguna ke daftar postingan dan menampilkan pesan sukses.
        return Redirect::route('posts.index')
            ->with('message', 'Data Berhasil Diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    // Menangani penghapusan postingan berdasarkan ID.
    public function destroy($id)
    {
        // Mencari postingan yang akan dihapus atau menampilkan error jika tidak ditemukan.
        $post = Post::findOrFail($id);
        // Menghapus postingan dari database.
        $post->delete();
        // Mengarahkan pengguna ke daftar postingan dan menampilkan pesan sukses.
        return Redirect::route('posts.index')
            ->with('message', 'Data Berhasil Dihapus!');
    }
}