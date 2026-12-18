@extends('layouts.app')

@section('title', 'Nova knjiga · Knjižnica')

@section('content')
    <a class="back" href="{{ route('books.index') }}">Nazaj na knjige</a>
    <header class="page-heading"><h1>Nova knjiga</h1></header>

    <form method="POST" action="{{ route('books.store') }}" novalidate>
        @csrf
        @include('books._form')
        <div class="actions">
            <button type="submit">Shrani</button>
            <a href="{{ route('books.index') }}">Prekliči</a>
        </div>
    </form>
@endsection
