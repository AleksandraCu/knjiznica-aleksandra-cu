@extends('layouts.app')

@section('title')
    {{ $author->first_name }} {{ $author->last_name }} · Knjižnica
@endsection

@section('content')
    <a class="back" href="{{ route('authors.index') }}">Nazaj na avtorje</a>
    <header class="page-heading">
        <h1>{{ $author->first_name }} {{ $author->last_name }}</h1>
    </header>

    <dl class="details">
        <div><dt>Leto rojstva</dt><dd>{{ $author->birth_year ?? '—' }}</dd></div>
        <div><dt>E-naslov</dt><dd>{{ $author->email ?? '—' }}</dd></div>
        <div><dt>Aktiven</dt><dd>{{ $author->is_active ? 'Da' : 'Ne' }}</dd></div>
    </dl>
    <h2>Biografija</h2>
    <p class="multiline">{{ $author->bio ?? 'Biografija še ni vpisana.' }}</p>

    <h2>Knjige</h2>
    @if ($author->books->isEmpty())
        <p>Za tega avtorja še ni vpisanih knjig.</p>
    @else
        <ul>
            @foreach ($author->books as $book)
                <li><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></li>
            @endforeach
        </ul>
    @endif

    <div class="actions">
        <a class="button" href="{{ route('authors.edit', $author) }}">Uredi</a>
        <form method="POST" action="{{ route('authors.destroy', $author) }}" onsubmit="return confirm('Želite izbrisati tega avtorja?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="remove">Izbriši</button>
        </form>
    </div>
@endsection
