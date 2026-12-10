@extends("layout")

@section("content")

    @auth

        <div class="container w-5/6 mt-0 mx-auto p-5">
            <h1 class="text-4xl text-center text-black dark:text-gray-300 mb-8">Könyvek</h1>

            <form method="GET" action="{{ route('books.index') }}" class="mb-8 flex gap-2 max-w-xl mx-auto">
                <input type="search"
                       name="q"
                       value="{{ request('q') }}"
                       placeholder="Keresés cím, szerző, műfaj vagy ISBN alapján…"
                       class="flex-1 px-4 py-2 text-sm text-black dark:text-gray-200 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <button type="submit"
                        class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                    Keresés
                </button>
            </form>

            <div id="results">
                @if(request('q'))
                    <p class="mb-4 text-sm text-center text-gray-600 dark:text-gray-400">
                        {{ $books->total() }} találat a következőre: „{{ request('q') }}”
                    </p>
                @endif

                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @forelse($books as $book)
                        <article class="relative flex flex-col p-5 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-sm hover:shadow-md hover:border-blue-400 dark:hover:border-blue-500 transition">
                            <h2 class="text-xl font-semibold text-black dark:text-gray-200">
                                <a href="{{ route('books.show', $book) }}"
                                   class="after:absolute after:inset-0 after:content-['']">
                                    {{ $book->title }}
                                </a>
                            </h2>

                            @if($book->authors)
                                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                    @foreach($book->authors as $author)
                                            <a href="{{ route('authors.show', $author->id) }}"
                                               class="relative z-10 text-blue-600 dark:text-blue-400 hover:underline">
                                                {{ $author->name }}
                                            </a>
                                    @endforeach
                                </p>
                            @endif

                            <dl class="mt-2 text-sm text-gray-600 dark:text-gray-400 space-y-1">
                                @if($book->publication_year)
                                    <div><dt class="inline font-medium">Kiadás éve:</dt> <dd class="inline">{{ $book->publication_year }}</dd></div>
                                @endif
                                <div><dt class="inline font-medium">ISBN:</dt> <dd class="inline">{{ $book->isbn }}</dd></div>
                            </dl>

                            @if($book->genres)
                                <div class="mt-4">
                                    @foreach($book->genres as $genre)
                                        <a href="{{ route('genres.show', $genre->id) }}"
                                           class="relative z-10 inline-block px-2.5 py-0.5 text-xs font-medium rounded-full bg-blue-100 text-blue-800 hover:bg-blue-200 dark:bg-blue-900 dark:text-blue-200 dark:hover:bg-blue-800">
                                            {{ $genre->genre }}
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </article>
                    @empty
                        <p class="col-span-full text-center text-gray-600 dark:text-gray-400">Nincs a keresésnek megfelelő könyv.</p>
                    @endforelse
                </div>

                <div class="mt-8">
                    {{ $books->links() }}
                </div>
            </div>
        </div>
        <script>
            (function () {
                const input = document.querySelector('input[name="q"]');
                const results = document.getElementById('results');
                let timer, controller;

                input.addEventListener('input', () => {
                    clearTimeout(timer);
                    timer = setTimeout(async () => {
                        const url = new URL(input.form.action);
                        const term = input.value.trim();
                        if (term !== '') url.searchParams.set('q', term);

                        controller?.abort();
                        controller = new AbortController();

                        try {
                            const res = await fetch(url, { signal: controller.signal });
                            const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
                            const fresh = doc.getElementById('results');
                            if (fresh) {
                                results.innerHTML = fresh.innerHTML;
                                history.replaceState(null, '', url);
                            }
                        } catch (e) {
                            if (e.name !== 'AbortError') console.error(e);
                        }
                    }, 300);
                });
            })();
        </script>

    @elseguest
        <ul class="p-2 text-sm text-body font-medium" aria-labelledby="user-menu-button">
            <li><a href="/login" onclick="event.preventDefault(); openDialog('login-dialog')" class="inline-flex items-center w-full p-2 text-blue-600 dark:text-blue-400 hover:bg-gray-400 dark:hover:bg-gray-700 rounded">Bejelentkezés</a></li>
            <li><a href="/register" onclick="event.preventDefault(); openDialog('register-dialog')" class="inline-flex items-center w-full p-2 text-blue-600 dark:text-blue-400 hover:bg-gray-400 dark:hover:bg-gray-700 rounded">Csatlakozz!</a></li>
        </ul>
    @endauth

@endsection
