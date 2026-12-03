<?php

namespace App\Http\Controllers;

use App\Models\Books;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));

        $books = Books::with(['author', 'genre'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('isbn', 'like', "%{$search}%")
                        ->orWhereHas('author', fn ($a) => $a->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('genre', fn ($g) => $g->where('name', 'like', "%{$search}%"));
                });
            })
            ->orderBy('title')
            ->paginate(12)
            ->withQueryString();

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
