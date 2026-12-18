@extends('layouts.app')

@section('title', 'Avtorji · Knjižnica')

@section('content')
    <header class="page-heading">
        <h1>Avtorji</h1>
        <a class="button" href="{{ route('authors.create') }}">Nov avtor</a>
    </header>

    <table class="catalog" aria-label="Seznam avtorjev">
        <thead>
            <tr>
                <th scope="col">Ime in priimek</th>
                <th scope="col">Leto rojstva</th>
                <th scope="col">Število knjig</th>
                <th scope="col">Aktiven</th>
                <th scope="col">Urejanje</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($authors as $author)
                <tr>
                    <td><a href="{{ route('authors.show', $author) }}">{{ $author->first_name }} {{ $author->last_name }}</a></td>
                    <td data-label="Leto rojstva">{{ $author->birth_year ?? '—' }}</td>
                    <td data-label="Število knjig">{{ $author->books_count }}</td>
                    <td data-label="Aktiven">{{ $author->is_active ? 'Da' : 'Ne' }}</td>
                    <td class="table-action"><a href="{{ route('authors.edit', $author) }}" aria-label="Uredi avtorja {{ $author->first_name }} {{ $author->last_name }}">Uredi</a></td>
                </tr>
            @empty
                <tr><td colspan="5">V knjižnici še ni avtorjev.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
