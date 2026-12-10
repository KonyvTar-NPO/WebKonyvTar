<?php

namespace App\Http\Controllers;

use App\Services\KonyvtarApi;

class AuthorController extends Controller
{
    public function __construct(private KonyvtarApi $api)
    {
    }

    public function index()
    {
        $authors = $this->api->all('authors');

        return view('authors.index', compact('authors'));
    }

    public function show(string $author)
    {
        $author = $this->api->item($this->api->get("authors/{$author}"));

        // Use the books embedded in the author if the API sends them,
        // otherwise ask the book list for this author's books.
        $books = isset($author->books)
            ? collect($author->books)
            : $this->api->all('books', ['author_id' => $author->id]);

        $author->books = $books->sortBy('title', SORT_NATURAL | SORT_FLAG_CASE)->values();

        return view('authors.show', compact('author'));
    }
}
