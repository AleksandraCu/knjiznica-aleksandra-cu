@extends('layouts.app')

@section('title', 'Uredi avtorja · Knjižnica')

@section('content')
    <a class="back" href="{{ route('authors.show', $author) }}">Nazaj na avtorja</a>
    <header class="page-heading"><h1>Uredi avtorja</h1></header>

    <form method="POST" action="{{ route('authors.update', $author) }}" novalidate>
        @csrf
        @method('PUT')
        @include('authors._form')
        <div class="actions">
            <button type="submit">Shrani</button>
            <a href="{{ route('authors.show', $author) }}">Prekliči</a>
        </div>
    </form>
@endsection
