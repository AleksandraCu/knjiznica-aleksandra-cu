@extends('layouts.app')

@section('title', 'Knjige · Knjižnica')

@section('content')
    <header class="page-heading">
        <h1>Knjige</h1>
        <a class="button" href="{{ route('books.create') }}">Nova knjiga</a>
    </header>

    <search aria-label="Iskanje knjig">
        <form class="catalog-search" method="GET" action="{{ route('books.index') }}">
            <label for="search">Iskanje po naslovu</label>
            <div class="search-controls">
                <input id="search" name="search" type="search" value="{{ $search }}">
                <button type="submit">Išči</button>
            </div>
            @if ($search !== '')
                <a class="clear-search" href="{{ route('books.index') }}">Prikaži vse knjige</a>
            @endif
        </form>
    </search>

    <table class="catalog" aria-label="Seznam knjig">
        <thead>
            <tr>
                <th scope="col">Naslov</th>
                <th scope="col">Avtor</th>
                <th scope="col">Jezik</th>
                <th scope="col">Strani</th>
                <th scope="col">Izvodi</th>
                <th scope="col">Na voljo</th>
                <th scope="col">Urejanje</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($books as $book)
                <tr>
                    <td><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></td>
                    <td data-label="Avtor">
                        @if ($book->author)
                            {{ $book->author?->first_name }} {{ $book->author?->last_name }}
                        @else
                            Izbrisan avtor
                        @endif
                    </td>
                    <td data-label="Jezik">{{ __('knjiznica.jeziki', [], 'sl')[$book->language] ?? $book->language }}</td>
                    <td data-label="Strani">{{ $book->pages }}</td>
                    <td data-label="Izvodi">{{ $book->copies }}</td>
                    <td data-label="Na voljo">{{ $book->is_available ? 'Da' : 'Ne' }}</td>
                    <td class="table-action"><a href="{{ route('books.edit', $book) }}" aria-label="Uredi knjigo {{ $book->title }}">Uredi</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">
                        @if ($books->total() > 0)
                            Na tej strani ni knjig.
                        @elseif ($search !== '')
                            Za »{{ $search }}« ni zadetkov.
                        @else
                            V knjižnici še ni knjig.
                        @endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <nav class="pagination" aria-label="Strani seznama knjig">
        @if ($books->previousPageUrl())
            <a href="{{ $books->previousPageUrl() }}" rel="prev">Prejšnja</a>
        @endif
        <span>Stran {{ $books->currentPage() }} od {{ $books->lastPage() }}</span>
        @if ($books->nextPageUrl())
            <a href="{{ $books->nextPageUrl() }}" rel="next">Naslednja</a>
        @endif
    </nav>
@endsection
