<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Book;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::where('is_published', true)
            ->latest()
            ->paginate(12);

        return view('books.index', compact('books'));
    }

    public function show(string $slug)
    {
        $book = Book::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        return view('books.show', compact('book'));
    }
}
