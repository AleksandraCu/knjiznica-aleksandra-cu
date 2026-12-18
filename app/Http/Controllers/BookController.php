<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookRequest;
use App\Models\Author;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $input = $request->query('search');
        $search = is_string($input) ? trim($input) : '';
        $query = Book::with('author')->orderBy('title')->orderBy('id');

        if ($search !== '') {
            $query->where('title', 'like', '%' . $search . '%');
        }

        $books = $query->paginate(10);
        if ($search !== '') {
            $books->appends(['search' => $search]);
        }

        return view('books.index', compact('books', 'search'));
    }

    public function create()
    {
        $book = new Book(['language' => 'sl', 'copies' => 1, 'is_available' => true]);
        $authors = Author::orderBy('last_name')->get();

        return view('books.create', compact('book', 'authors'));
    }

    public function store(BookRequest $request)
    {
        $book = Book::create($request->validated());

        return redirect()->route('books.show', $book)
            ->with('success', 'Knjiga je dodana.');
    }

    public function show(Book $book)
    {
        $book->load('author');

        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        $authors = Author::orderBy('last_name')->get();

        return view('books.edit', compact('book', 'authors'));
    }

    public function update(BookRequest $request, Book $book)
    {
        $book->update($request->validated());

        return redirect()->route('books.show', $book)
            ->with('success', 'Spremembe so shranjene.');
    }

    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()->route('books.index')
            ->with('success', 'Knjiga je izbrisana.');
    }
}
