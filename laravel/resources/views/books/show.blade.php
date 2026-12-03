@extends("layout")

@section("content")

    @auth
        <div class="container w-5/6 mt-0 mx-auto p-5">
            <a href="{{ route('books.index') }}" class="text-sm text-blue-600 dark:text-blue-400 hover:underline">&larr; Vissza a könyvekhez</a>

            <h1 class="mt-4 text-4xl text-black dark:text-gray-300">{{ $book->title }}</h1>

            @if($book->author)
                <p class="mt-2 text-lg text-gray-600 dark:text-gray-400">
                    Szerző:
                    <a href="{{ route('authors.show', $book->author) }}"
                       class="text-blue-600 dark:text-blue-400 hover:underline">
                        {{ $book->author->name }}
                    </a>
                </p>
            @endif

            @if($book->genre)
                <div class="mt-4">
                    <a href="{{ route('genres.show', $book->genre) }}"
                       class="inline-block px-3 py-1 text-sm font-medium rounded-full bg-blue-100 text-blue-800 hover:bg-blue-200 dark:bg-blue-900 dark:text-blue-200 dark:hover:bg-blue-800">
                        {{ $book->genre->name }}
                    </a>
                </div>
            @endif

            <dl class="mt-6 text-sm text-gray-600 dark:text-gray-400 space-y-1">
                @if($book->publication_year)
                    <div><dt class="inline font-medium">Kiadás éve:</dt> <dd class="inline">{{ $book->publication_year }}</dd></div>
                @endif
                <div><dt class="inline font-medium">ISBN:</dt> <dd class="inline">{{ $book->isbn }}</dd></div>
            </dl>
        </div>
        <p class="font-bold w-max size-20 text-center">IDE LISTÁZD KI MELYIK KÖNYVTÉRBAN VANNAK </p>
        <p class="font-bold w-max size-20 text-center">A MŰFAJ BUBORÉK LEGYEN A CÍM MELLETT </p>
    @endauth

@endsection
