<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;

class dashboardAdminController extends Controller
{
    public function index()
    {
        $totalBuku      = Book::count();
        $totalPeminjam  = Borrowing::distinct('name')->count('name');
        $sedangDipinjam = Borrowing::where('status', 'borrowed')->count();


        // Data chart 6 bulan terakhir
        $chartData = Borrowing::selectRaw('MONTH(borrow_date) as bulan, COUNT(*) as total')
            ->whereYear('borrow_date', now()->year)
            ->whereRaw('borrow_date >= ?', [now()->subMonths(5)->startOfMonth()])
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();


        return view('dashboard', compact(
            'totalBuku',
            'totalPeminjam',
            'sedangDipinjam',
            'chartData'
        ));
    }
}
