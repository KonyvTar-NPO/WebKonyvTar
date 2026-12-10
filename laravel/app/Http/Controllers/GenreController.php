<?php

namespace App\Http\Controllers;

use App\Services\KonyvtarApi;

class GenreController extends Controller
{
    public function __construct(private KonyvtarApi $api)
    {
    }

    public function index()
    {
        $genres = $this->api->all('genres');

        return view('genres.index', compact('genres'));
    }

    public function show(string $genre)
    {
        // The API has no GET genres/{id}, so find the genre in the list.
        $found = $this->api->all('genres')->firstWhere('id', $genre);

        abort_if($found === null, 404);

        $found->books = $this->api->all('books', ['genre_id' => $found->id])
            ->sortBy('title', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        return view('genres.show', ['genre' => $found]);
    }
}
