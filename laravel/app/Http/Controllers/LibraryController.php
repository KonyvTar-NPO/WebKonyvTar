<?php

namespace App\Http\Controllers;

use App\Services\KonyvtarApi;

class LibraryController extends Controller
{
    public function __construct(private KonyvtarApi $api)
    {
    }

    public function index()
    {
        $libraries = $this->api->all('libraries');

        return view('libraries.index', compact('libraries'));
    }

    public function show(string $library)
    {
        $library = $this->api->item($this->api->get("libraries/{$library}"));

        return view('libraries.show', compact('library'));
    }
}
