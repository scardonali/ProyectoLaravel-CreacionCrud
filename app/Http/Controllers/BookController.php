<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::all();
        return view('books',compact('books'));
    }
    public function store(Request $request)
    {
        $book = new Book();
        $book->name = $request->nombre;
        $book->price = $request->precio;
        $book->save();
        return redirect()->route('books.index');
        }
        public function destroy($id)
        {
            
            $book = Book::find($id);
            $book->delete();
            return redirect()->route('books.index');
        }

}

