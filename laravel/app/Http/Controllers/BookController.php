<?php

namespace App\Http\Controllers;

use App\Models\Books;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $books = Books::with(['author', 'genre'])->orderBy('title')->get();
        return view('books.index', compact('books'));
    }

    public function show($id)
    {
        $book = Books::find($id);
        return view('books.show', compact('book'));
    }
    public function edit(Request $request)
    {

    }

    public function update(Request $request)
    {

    }

    public function destroy(Request $request)
    {

    }
}
