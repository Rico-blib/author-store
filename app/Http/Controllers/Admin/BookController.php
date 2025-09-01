<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::latest()->paginate(10);
        return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        return view('admin.books.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'slug'        => 'nullable|string|max:255|unique:books,slug',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'sale_price'  => 'nullable|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'cover'       => 'nullable|image|max:2048',
            'sample_file' => 'nullable|mimes:pdf,doc,docx,txt|max:5120',
            'ebook'       => 'nullable|mimes:pdf,epub,mobi|max:51200', // 50MB max
        ]);

        // Slug fallback
        $slug = $data['slug'] ?? Str::slug($data['title']);
        $originalSlug = $slug;
        $i = 1;
        while (Book::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $i++;
        }

        $bookData = [
            'title'       => $data['title'],
            'slug'        => $slug,
            'description' => $data['description'] ?? null,
            'price'       => $data['price'],
            'sale_price'  => $data['sale_price'] ?? null,
            'stock'       => $data['stock'],
            'is_published' => $request->has('is_published'),
        ];

        // ✅ Handle uploads
        if ($request->hasFile('cover')) {
            $bookData['cover_path'] = $request->file('cover')->store('books/covers', 'public');
        }

        if ($request->hasFile('sample_file')) {
            $bookData['sample_path'] = $request->file('sample_file')->store('books/samples', 'public');
        }

        if ($request->hasFile('ebook')) {
            $bookData['ebook_path'] = $request->file('ebook')->store('', 'ebooks');
            // stored in storage/app/private/ebooks
        }

        Book::create($bookData);

        return redirect()->route('admin.books.index')->with('success', 'Book created successfully.');
    }

    public function show(Book $book)
    {
        return view('admin.books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        return view('admin.books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'slug'        => 'nullable|string|max:255|unique:books,slug,' . $book->id,
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'sale_price'  => 'nullable|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'cover'       => 'nullable|image|max:2048',
            'sample_file' => 'nullable|mimes:pdf,doc,docx,txt|max:5120',
            'ebook'       => 'nullable|mimes:pdf,epub,mobi|max:51200',
        ]);

        // Slug
        $slug = $data['slug'] ?? Str::slug($data['title']);
        if ($slug !== $book->slug) {
            $originalSlug = $slug;
            $i = 1;
            while (Book::where('slug', $slug)->where('id', '!=', $book->id)->exists()) {
                $slug = $originalSlug . '-' . $i++;
            }
        }

        $bookData = [
            'title'       => $data['title'],
            'slug'        => $slug,
            'description' => $data['description'] ?? null,
            'price'       => $data['price'],
            'sale_price'  => $data['sale_price'] ?? null,
            'stock'       => $data['stock'],
            'is_published' => $request->has('is_published'),
        ];

        // ✅ Handle uploads
        if ($request->hasFile('cover')) {
            $bookData['cover_path'] = $request->file('cover')->store('books/covers', 'public');
        }

        if ($request->hasFile('sample_file')) {
            $bookData['sample_path'] = $request->file('sample_file')->store('books/samples', 'public');
        }

        if ($request->hasFile('ebook')) {
            $bookData['ebook_path'] = $request->file('ebook')->store('', 'ebooks');
        }

        $book->update($bookData);

        return redirect()->route('admin.books.index')->with('success', 'Book updated.');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('admin.books.index')->with('success', 'Book deleted.');
    }
}
