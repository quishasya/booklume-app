<?php

namespace App\Http\Controllers;

use App\Models\categories;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    // menampilkan semua data kategori
    public function index() {
        $categories = Categories::all(); //menyimpan semua data kategori ke dalam variabel $categories
        return view('admin.category.index', compact('categories')); //mengirim data kategori ke view admin.category.index (nambah row)       
    }

    // untuk menambahkan data kategori baru
    public function store(Request $request) {
        // dd($request->all());

        // validasi apakah datanya benar dan sesuai harapan
        $request->validate([
            'name' => 'required|string|max:225'
        ], [ //validasi inputan dari form, jika tidak valid maka akan kembali ke halaman sebelumnya dengan pesan error
            'name.required' => 'Nama kategori masih kosong',
        ]);

        // menyimpan data kategori baru ke database
        Categories::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);

        return back()->with('success', 'Kategori berhasil ditambahkan!');
        //                  [key]       [value]
    }

    // untuk mengupdate data kategori
    public function update(Request $request, $id) {
         // validasi apakah datanya benar dan sesuai harapan
        $request->validate([
            'name' => 'required|string|max:225'
        ], [ //validasi inputan dari form, jika tidak valid maka akan kembali ke halaman sebelumnya dengan pesan error
            'name.required' => 'Nama kategori masih kosong',
        ]);

        // update data kategori baru ke database
        $category = Categories::findOrFail($id); //mencari data kategori berdasarkan id, jika tidak ditemukan maka akan menampilkan error 404
        
        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);

        return back()->with('success', 'Kategori berhasil diperbarui!');
    }

    // untuk menghapus data kategori
    public function destroy($id) {
        // cek data
        $category = Categories::findOrFail($id); //mencari data kategori berdasarkan id
        // menghapus data
        $category->delete();

        // data session nya adalah 'success' sedangkan value nya  'Kategori berhasil dihapus!'
        return back()->with('success', 'Kategori berhasil dihapus!');
    }
}
