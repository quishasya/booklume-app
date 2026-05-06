<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookRequest;
use App\Models\Book;
use App\Models\Categories;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with('category')->latest()->get(); // ambil data buku sama kategori, urutkan dari yg terbaru
        return view('admin.book.index', compact('books')); // kirim data buku ke view
    }

    public function create()
    {
        $categories = Categories::all();    
        return  view('admin.book.create', compact('categories'));   
    }       

    public function upload(BookRequest $request) {     
        // dd($request->all());

        // data cover berupa image (buat naro file cover dimana)
        $coverPath = null;
        // cek apakah ada file cover yang diupload 
        if ($request->hasFile('cover')) {
            $coverPath = $request->file('cover')->store('cover', 'public'); // simpan file cover di folder storage/app/public/cover
        }  

        Book::create([
            'category_id' => $request->category_id,
            'title'       => $request->title,
            'author'      => $request->author,
            'publisher'   => $request->publisher,
            'year'        => $request->year,
            'stock'       => $request->stock,
            'cover'       => $coverPath,
            'description' => $request->description,
        ]);

        return redirect(route('admin.book.index'))->with('success', 'Buku berhasil ditambahkan!');
    }

    public function detail($id)
    {   
        $book = Book::with('category')->findOrFail($id); // ambil data buku berdasarkan id, sama relasi kategori    
        return view('admin.book.detail', compact('book')); // kirim data buku ke view   
    }   

    public function edit($id)
    {    
        $categories = Categories::all();
         $book = Book::with('category')->findOrFail($id);
        return view('admin.book.edit', compact('categories', 'book'));
    }       

    public function update(BookRequest $request, $id) {
        $book = Book::findOrFail($id);

        // Handle Cover Update
        if ($request->hasFile('cover')) {   
            // menghapus cover lama jika ada
            if ($book->cover && Storage::disk('public')->exists($book->cover)) { 
                Storage::disk('public')->delete($book->cover);
            }

            // upload cover baru
            $coverPath = $request->file('cover')->store('cover', 'public');
        }  else {
            // jika tidak upload cover baru, tetap gunakan cover lama
            $coverPath = $book->cover;
        }     

        // Update data book
        $book->update([
            'category_id' => $request->category_id,
            'title'       => $request->title,
            'author'      => $request->author,
            'publisher'   => $request->publisher,
            'year'        => $request->year,
            'stock'       => $request->stock,
            'cover'       => $coverPath,
            'description' => $request->description,
        ]);

        return redirect(route('admin.book.index'))->with('success', 'Buku berhasil diperbarui!');

    }

    public function delete($id) {
        $book = Book::findOrFail($id);

        $book->delete();
        return redirect(route('admin.book.index'))->with('success', 'Buku berhasil dihapus!');
        if ($book->cover && Storage::disk('public')->exists($book->cover)) {
            Storage::disk('public')->delete($book->cover);
        }
    }
}
