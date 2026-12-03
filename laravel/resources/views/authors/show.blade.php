@extends("layout")

@section("content")

    @auth
        <div class="container w-5/6 mt-0 mx-auto p-5">
            <a href="{{ route('books.index') }}" class="text-sm text-blue-600 dark:text-blue-400 hover:underline">&larr; Vissza a könyvekhez</a>

            <h1 class="mt-4 mb-2 text-4xl text-black dark:text-gray-300">{{ $author->name }}</h1>
            <p class="mb-8 text-sm text-gray-600 dark:text-gray-400">
                {{ $author->books->count() }} könyv
            </p>

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse($author->books as $book)
                    <article class="flex flex-col p-5 bg-gray-100 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-sm hover:shadow-md transition-shadow">
                        <h2 class="text-xl font-semibold text-black dark:text-gray-200">
                            <a href="{{ route('books.show', $book) }}" class="hover:underline">
                                {{ $book->title }}
                            </a>
                        </h2>

                        @if($book->publication_year)
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">{{ $book->publication_year }}</p>
                        @endif

                        @if($book->genre)
                            <div class="mt-4">
                                <a href="{{ route('genres.show', $book->genre) }}"
                                   class="inline-block px-2.5 py-0.5 text-xs font-medium rounded-full bg-blue-100 text-blue-800 hover:bg-blue-200 dark:bg-blue-900 dark:text-blue-200 dark:hover:bg-blue-800">
                                    {{ $book->genre->name }}
                                </a>
                            </div>
                        @endif
                    </article>
                @empty
                    <p class="text-gray-600 dark:text-gray-400">Ettől a szerzőtől még nincs könyv.</p>
                @endforelse
            </div>
        </div>
    @endauth

@endsection
