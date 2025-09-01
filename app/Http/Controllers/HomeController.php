<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Book;
use App\Models\Testimonial;


class HomeController extends Controller
{
    public function index()
    {
        // For now, let’s just show the first author (you can adjust later if multiple authors)
        $author = Author::first();
        // Fetch latest 6 published books
        $latestBooks = Book::where('is_published', true)
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        // featured testimonials for homepage (visible scope as set earlier)
        $testimonials = Testimonial::visible()->take(6)->get();

        return view('home', compact('author', 'latestBooks','testimonials'));
    }
}
