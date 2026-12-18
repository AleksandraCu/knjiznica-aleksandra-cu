@extends('layouts.app')

@section('title', 'Knjige · Knjižnica')

@section('content')
    <header class="page-heading">
        <h1>Knjige</h1>
        @if ($books->total() > 0 || $search !== '' || $books->currentPage() > 1)
            <a class="button" href="{{ route('books.create') }}">Nova knjiga</a>
        @endif
    </header>

    <search aria-label="Iskanje knjig">
        <form class="catalog-search" method="GET" action="{{ route('books.index') }}">
            <label for="search">Iskanje po naslovu</label>
            <div class="search-controls">
                <input id="search" name="search" type="search" value="{{ $search }}">
                <button type="submit">Išči</button>
            </div>
            @if ($search !== '' && $books->isNotEmpty())
                <a class="clear-search" href="{{ route('books.index') }}">Prikaži vse knjige</a>
            @endif
        </form>
    </search>

    @if ($books->isNotEmpty())
        <ul class="slips" aria-label="Seznam knjig" role="list">
            @foreach ($books as $book)
                <li class="slip">
                    <h2 class="slip-title"><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></h2>
                    <p class="slip-author">
                        @if ($book->author)
                            <a href="{{ route('authors.show', $book->author) }}">{{ $book->author->first_name }} {{ $book->author->last_name }}</a>
                        @else
                            Izbrisan avtor
                        @endif
                    </p>
                    <dl class="slip-facts">
                        <div>
                            <dt>Jezik</dt>
                            <dd>{{ __('knjiznica.jeziki', [], 'sl')[$book->language] ?? $book->language }}</dd>
                        </div>
                        <div>
                            <dt>Strani</dt>
                            <dd>{{ $book->pages }}</dd>
                        </div>
                        <div>
                            <dt>Izvodi</dt>
                            <dd>{{ $book->copies }}</dd>
                        </div>
                    </dl>
                    <div class="slip-actions">
                        <span class="loan-status {{ $book->is_available ? 'available' : '' }}">{{ $book->is_available ? 'Na voljo za izposojo' : 'Ni na voljo za izposojo' }}</span>
                        <a href="{{ route('books.edit', $book) }}" aria-label="Uredi knjigo {{ $book->title }}">Uredi</a>
                    </div>
                </li>
            @endforeach
        </ul>
    @elseif ($books->currentPage() > $books->lastPage())
        <section class="empty-slip">
            <h2>Na tej strani ni knjig.</h2>
            <a href="{{ $books->url(1) }}">Na prvo stran seznama</a>
        </section>
    @elseif ($search !== '')
        <section class="empty-slip">
            <h2>Za »{{ $search }}« ni zadetkov.</h2>
            <a href="{{ route('books.index') }}">Prikaži vse knjige</a>
        </section>
    @else
        <section class="empty-slip">
            <h2>V knjižnici še ni knjig.</h2>
            <a class="button" href="{{ route('books.create') }}">Nova knjiga</a>
        </section>
    @endif

    @if ($books->isNotEmpty())
        <nav class="pagination" aria-label="Strani seznama knjig">
            @if ($books->previousPageUrl())
                <a href="{{ $books->previousPageUrl() }}" rel="prev">Prejšnja</a>
            @endif
            <span>Stran {{ $books->currentPage() }} od {{ $books->lastPage() }}</span>
            @if ($books->nextPageUrl())
                <a href="{{ $books->nextPageUrl() }}" rel="next">Naslednja</a>
            @endif
        </nav>
    @endif
@endsection
