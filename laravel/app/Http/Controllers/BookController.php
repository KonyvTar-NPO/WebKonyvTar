<?php

namespace App\Http\Controllers;

use App\Services\KonyvtarApi;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function __construct(private KonyvtarApi $api)
    {
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));

        $query = array_filter([
            'search' => $search,
            'page' => $request->query('page'),
            'per_page' => 12,
        ], fn ($value) => $value !== null && $value !== '');

        $books = $this->api->paginate($this->api->get('books', $query), $request);

        return view('books.index', compact('books'));
    }

    public function show(string $book)
    {
        $book = $this->api->item($this->api->get("books/{$book}"));

        return view('books.show', compact('book'));
    }
}
