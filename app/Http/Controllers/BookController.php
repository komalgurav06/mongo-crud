<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::all();
        return view('books.index', compact('books'));
    }

    public function create()
    {
        return view('books.create');
    }

    public function store(Request $request)
    {
        Book::create([
            'title' => $request->title,
            'author'=> $request->author,
            'price' => $request->price,
        ]);
        return redirect()->route('books.index')
            ->with('success', 'Book Added Successfully!!');
    }

    public function edit($id)
    {
        $book = Book::find($id);
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, $id)
    {
        $book = Book::find($id);

        $book->update([
            'title' => $request->title,
            'author'=> $request->author,
            'price' => $request->price,
        ]);
        return redirect()->route('books.index')
            ->with('success', 'Book Updeted Successfully!!');
    }

    public function destroy($id)
    {
        $book = Book::find($id);
        $book->delete();
        return redirect()->route('books.index')
            ->with('success', 'Book Deleted Successfully!!');
    }
}
