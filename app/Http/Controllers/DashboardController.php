<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Reader;
use App\Models\Issue;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooks = Book::count();
        $totalReaders = Reader::count();
        $totalIssued = Issue::count();

        return response()->json([
            'total_books' => $totalBooks,
            'total_readers' => $totalReaders,
            'total_issued' => $totalIssued,
        ], 200);
    }
}
