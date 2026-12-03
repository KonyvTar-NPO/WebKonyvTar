<?php

namespace App\Http\Controllers;

use App\Models\Authors;
use Illuminate\Http\Request;
use App\Models\Genres;

class GenreController extends Controller
{
    public function index()
    {
        $genres = Genres::all();
        return view('genres.index', compact('genres'));
    }

    public function show(Genres $genre)
    {
        $genre->load(['books' => fn ($q) => $q->orderBy('title'), 'books.author']);

        return view('genres.show', compact('genre'));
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
