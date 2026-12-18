@extends('layouts.app')

@section('title')
    {{ $book->title }} · Knjižnica
@endsection

@section('content')
    <a class="back" href="{{ route('books.index') }}">Nazaj na knjige</a>
    <header class="page-heading">
        <h1>{{ $book->title }}</h1>
    </header>
    <dl class="details">
        <div>
            <dt>Avtor</dt>
            <dd>
                @if ($book->author)
                    <a href="{{ route('authors.show', $book->author) }}">{{ $book->author?->first_name }} {{ $book->author?->last_name }}</a>
                @else
                    Izbrisan avtor
                @endif
            </dd>
        </div>
        <div><dt>Podnaslov</dt><dd>{{ $book->subtitle ?? '—' }}</dd></div>
        <div><dt>ISBN</dt><dd>{{ $book->isbn }}</dd></div>
        <div><dt>Jezik</dt><dd>{{ __('knjiznica.jeziki', [], 'sl')[$book->language] ?? $book->language }}</dd></div>
        <div><dt>Število strani</dt><dd>{{ $book->pages }}</dd></div>
        <div><dt>Število izvodov</dt><dd>{{ $book->copies }}</dd></div>
        <div><dt>Na voljo za izposojo</dt><dd>{{ $book->is_available ? 'Da' : 'Ne' }}</dd></div>
        <div><dt>Datum in čas izida</dt><dd>{{ $book->published_at?->format('j. n. Y, H:i') ?? '—' }}</dd></div>
    </dl>
    <div class="actions">
        <a class="button" href="{{ route('books.edit', $book) }}">Uredi</a>
        <form method="POST" action="{{ route('books.destroy', $book) }}" onsubmit="return confirm('Želite izbrisati to knjigo?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="remove">Izbriši</button>
        </form>
    </div>
@endsection
