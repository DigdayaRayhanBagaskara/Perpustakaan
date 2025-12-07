<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Book;
use App\Peminjaman;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $books = Book::orderBy('id', 'DESC')->get();
        $i = 0;
        foreach($books as $book){
            $tot_pen = Peminjaman::where('book_id', $book->id)->count();
            $books[$i]['total_peminjaman'] = $tot_pen;
            $i++;
        }
        $books = collect($books)->sortBy('total_peminjaman')->reverse(); 
        return view('index', compact('books'));
    }
}
