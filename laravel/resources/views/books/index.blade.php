@extends("layout")

@section("content")

    @auth
        <div class="container w-5/6 mt-0 mx-auto p-5">
            <h1 class="text-4xl text-center text-black dark:text-gray-300 mb-8">Könyvek</h1>

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($books as $book)
                    <article class="flex flex-col p-5 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-sm hover:shadow-md transition-shadow">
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

                        @if($book->genre)
                            <div class="mt-4">
                                <a href="{{ route('genres.show', $book->genre) }}"
                                   class="inline-block px-2.5 py-0.5 text-xs font-medium rounded-full bg-blue-100 text-blue-800 hover:bg-blue-200 dark:bg-blue-900 dark:text-blue-200 dark:hover:bg-blue-800">
                                    {{ $book->genre->name }}
                                </a>
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>

    @elseguest
        <ul class="p-2 text-sm text-body font-medium" aria-labelledby="user-menu-button">
            <li><a href="/login" onclick="event.preventDefault(); openDialog('login-dialog')" class="inline-flex items-center w-full p-2 text-blue-600 dark:text-blue-400 hover:bg-gray-400 dark:hover:bg-gray-700 rounded">Bejelentkezés</a></li>
            <li><a href="/register" onclick="event.preventDefault(); openDialog('register-dialog')" class="inline-flex items-center w-full p-2 text-blue-600 dark:text-blue-400 hover:bg-gray-400 dark:hover:bg-gray-700 rounded">Csatlakozz!</a></li>
        </ul>
    @endauth

@endsection
