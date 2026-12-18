@extends('layouts.app')

@section('title', 'Uredi knjigo · Knjižnica')

@section('content')
    <a class="back" href="{{ route('books.show', $book) }}">Nazaj na knjigo</a>
    <header class="page-heading"><h1>Uredi knjigo</h1></header>

    <form method="POST" action="{{ route('books.update', $book) }}" novalidate>
        @csrf
        @method('PUT')
        @include('books._form')
        <div class="actions">
            <button type="submit">Shrani</button>
            <a href="{{ route('books.show', $book) }}">Prekliči</a>
        </div>
    </form>
@endsection
