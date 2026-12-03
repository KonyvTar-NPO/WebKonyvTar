@extends("layout")

@section("content")

    @auth
        <div class="container w-5/6 mt-0 mx-auto p-5">
            <a href="{{ route('books.index') }}" class="text-sm text-blue-600 dark:text-blue-400 hover:underline">&larr; Vissza a könyvekhez</a>

            <h1 class="mt-4 mb-2 text-4xl text-black dark:text-gray-300">{{ $genre->name }}</h1>
            <p class="mb-8 text-sm text-gray-600 dark:text-gray-400">
                {{ $genre->books->count() }} könyv
            </p>

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse($genre->books as $book)
                    <article class="flex flex-col p-5 bg-gray-100 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-sm hover:shadow-md transition-shadow">
                        <h2 class="text-xl font-semibold text-black dark:text-gray-200">
                            <a href="{{ route('books.show', $book) }}" class="hover:underline">
                                {{ $book->title }}
                            </a>
                        </h2>

                        @if($book->author)
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                <a href="{{ route('authors.show', $book->author) }}"
                                   class="text-blue-600 dark:text-blue-400 hover:underline">
                                    {{ $book->author->name }}
                                </a>
                            </p>
                        @endif

                        @if($book->publication_year)
                            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">{{ $book->publication_year }}</p>
                        @endif
                    </article>
                @empty
                    <p class="text-gray-600 dark:text-gray-400">Ebben a műfajban még nincs könyv.</p>
                @endforelse
            </div>
        </div>
    @endauth

@endsection
