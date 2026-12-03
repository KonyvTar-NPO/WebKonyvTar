<?php

namespace App\Http\Controllers;

use App\Models\Authors;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function index()
    {
        $authors = Authors::all();
        return view('authors.index', compact('authors'));
    }

    public function show(Authors $author)
    {
        $author->load(['books' => fn ($q) => $q->orderBy('title'), 'books.genre']);
        return view('authors.show', compact('author'));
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
