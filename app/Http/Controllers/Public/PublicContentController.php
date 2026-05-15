<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\Product;
use Illuminate\Http\Request;

class PublicContentController extends Controller
{
    /**
     * Menampilkan halaman daftar semua produk, dengan fungsionalitas filter.
     */
    public function showProducts(Request $request)
    {
        $categories = Category::where('type', 'Kategori Produk')->get();

        // [OPTIONAL, tapi bagus untuk modal]
        $species = Category::where('type', 'Spesies Budidaya')->get();
        $olahans = Category::where('type', 'Jenis Olahan')->get();

        // Mulai query builder
        $productsQuery = Product::query()->where('is_active', true);

        // Terapkan filter KATEGORI jika ada
        if ($request->filled('category')) {
            $productsQuery->where('category_id', $request->category);
        }

        // Terapkan filter PENCARIAN jika ada
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $productsQuery->where(function ($query) use ($searchTerm) {
                $query->where('name', 'like', '%' . $searchTerm . '%')
                    ->orWhere('description', 'like', '%' . $searchTerm . '%');
            });
        }

        // Eksekusi query dengan paginasi
        $products = $productsQuery->with('category')->latest()->paginate(12)->withQueryString();

        return view('public.products', compact('products', 'categories', 'species', 'olahans'));
    }

    /**
     * Menampilkan halaman daftar postingan berdasarkan kategori.
     * --- TELAH DIMODIFIKASI UNTUK PENCARIAN ---
     */
    public function showPostsByCategory(Request $request, $category)
    {
        // 1. Mulai query builder untuk Post
        $query = Post::query()
            ->where('is_published', true)
            ->where('category', $category);

        // 2. Cek jika ada input pencarian dari URL (?search=...)
        if ($request->has('search') && $request->input('search')) {
            $searchTerm = $request->input('search');

            // Tambahkan kondisi WHERE untuk mencari di judul dan konten
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'like', '%' . $searchTerm . '%')
                    ->orWhere('content', 'like', '%' . $searchTerm . '%');
            });
        }

        // 3. Eksekusi query dengan paginasi dan pertahankan query string
        $posts = $query->latest()->paginate(9)->withQueryString();

        return view('public.posts', compact('posts', 'category'));
    }

    /**
     * Menampilkan halaman detail satu postingan.
     */
    public function showPostDetail(Post $post)
    {
        // Pastikan hanya post yang sudah di-publish yang bisa diakses
        if (!$post->is_published) {
            abort(404);
        }

        // 🔥 1. TAMBAHIN QUERY INI BRO
        // Ambil 5 berita lain yang sudah publish & bukan berita ini
        $otherPosts = Post::where('is_published', true)
            ->where('id', '!=', $post->id) // Jangan tampilkan post yg lagi dibaca
            ->latest() // Ambil yang terbaru
            ->limit(5) // Batasi 5 aja
            ->get();

        // 🔥 2. UBAH RETURN VIEW-NYA JADI GINI
        return view('public.post-detail', [
            'post' => $post,
            'otherPosts' => $otherPosts,
        ]);
    }
}
