@extends('layouts.app')

@section('title', 'Nov avtor · Knjižnica')

@section('content')
    <a class="back" href="{{ route('authors.index') }}">Nazaj na avtorje</a>
    <header class="page-heading"><h1>Nov avtor</h1></header>

    <form method="POST" action="{{ route('authors.store') }}" novalidate>
        @csrf
        @include('authors._form')
        <div class="actions">
            <button type="submit">Shrani</button>
            <a href="{{ route('authors.index') }}">Prekliči</a>
        </div>
    </form>
@endsection
