<?php

namespace App\Http\Controllers;
use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;

use function Laravel\Prompts\alert;

class FrontController extends Controller
{
    // 
    public function index()
    {
        // get data book
        $books = Book::latest()->take(4)->get();
        return view('welcome', compact('books'));
    }   

    public function allBooks()
    {
        $books = Book::latest()->get();
        return view('front.all-books', compact('books'));
    } 

    public function detailBook($id)
    {
        $book = Book::findOrFail($id);
        return view('front.detail', compact('book'));
    }

    // create function untuk memproses peminjaman buku
    public function borrowBook($id, Request $request) {
        // dd($request->all()); -- untuk ngecek data yang dikirim dari form, nanti bisa dihapus setelah yakin data sudah benar

        // data yang diambil dari tag input di form
        $request->validate([
            'name'      => 'required|string|max:255',
            'phone'     => 'required|string|max:20',
            'duration'  => 'required|integer|in:3,7,14',
        ]);

        // ambil data durasi dan diubah ke jenis data integer
        $duration = (int) $request->input('duration'); 
        // data tanggal pinjam diambil dari tanggal sekarang
        $borrowDate = now();
        // data tanggal kembali diambil dari tanggal pinjam ditambah dengan durasi
        $returnDate = now()->addDays($duration);
        $code = strtoupper(uniqid('BRW-')); // generate kode peminjaman unik dengan prefix 'BRW'

        // cek stok buku 
        $book = Book::findOrFail($id);
        if ($book->stock <= 0) {
            return redirect()->back()->with('error', 'Sorry, this book is currently out of stock.');
        } 

        // simpan data peminjaman ke database
        $borrow = Borrowing::create([
            'book_id' => $id,
            'name' => $request->input('name'),
            'phone' => $request->input('phone'),
            'duration' => $duration,
            'borrow_date' => $borrowDate,
            'return_date' => $returnDate,
            'code' => $code,
            'status' => 'pending',
        ]);

        // kurangi stok buku
        $book->decrement('stock');

        return redirect()->route('book.detail.front', $id)->with([
            'borrow_success' => true,
            'borrow_code' => $code,
            'borrow_name' => $request->input('name'),
            'borrow_title' => $book->title,
            'borrow_duration' => $duration,
            'borrow_return' => $returnDate->translatedFormat('d F Y'),
        ]);
    }
}
