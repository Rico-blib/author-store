<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AuthorController extends Controller
{
    /**
     * Display a listing of the authors.
     */
    public function index()
    {
        $authors = Author::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.authors.index', compact('authors'));
    }

    /**
     * Show the form for creating a new author.
     */
    public function create()
    {
        return view('admin.authors.create');
    }

    /**
     * Store a newly created author in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:authors,slug',
            'bio' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
            'writing_journey' => 'nullable|string',
            'twitter' => 'nullable|url',
            'instagram' => 'nullable|url',
            'goodreads' => 'nullable|url',
        ]);

        // slug fallback
        $slug = $data['slug'] ?? Str::slug($data['name']);
        // ensure unique-ish slug
        $originalSlug = $slug;
        $i = 1;
        while (Author::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $i++;
        }

        $authorData = [
            'name' => $data['name'],
            'slug' => $slug,
            'bio' => $data['bio'] ?? null,
            'writing_journey' => $data['writing_journey'] ?? null,
            'social_links' => [
                'twitter' => $data['twitter'] ?? null,
                'instagram' => $data['instagram'] ?? null,
                'goodreads' => $data['goodreads'] ?? null,
            ],
        ];

        if ($request->hasFile('photo')) {
            $authorData['photo_path'] = $request->file('photo')->store('authors', 'public');
        }

        $author = Author::create($authorData);

        return redirect()->route('admin.authors.index')
            ->with('success', 'Author created.');
    }

    /**
     * Show the form for editing the specified author.
     */
    public function edit(Author $author)
    {
        return view('admin.authors.edit', compact('author'));
    }

    /**
     * Update the specified author in storage.
     */
    public function update(Request $request, Author $author)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:authors,slug,' . $author->id,
            'bio' => 'nullable|string',
            'writing_journey' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
            'twitter' => 'nullable|url',
            'instagram' => 'nullable|url',
            'goodreads' => 'nullable|url',
        ]);

        $slug = $data['slug'] ?? Str::slug($data['name']);
        // ensure unique slug if changed
        if ($slug !== $author->slug) {
            $originalSlug = $slug;
            $i = 1;
            while (Author::where('slug', $slug)->where('id', '!=', $author->id)->exists()) {
                $slug = $originalSlug . '-' . $i++;
            }
        }

        $author->name = $data['name'];
        $author->slug = $slug;
        $author->bio = $data['bio'] ?? null;
        $author->writing_journey= $data['writing_journey'] ?? null;
        $author->social_links = [
            'twitter' => $data['twitter'] ?? null,
            'instagram' => $data['instagram'] ?? null,
            'goodreads' => $data['goodreads'] ?? null,
        ];

        if ($request->hasFile('photo')) {
            // delete old photo if present
            if ($author->photo_path) {
                Storage::disk('public')->delete($author->photo_path);
            }
            $author->photo_path = $request->file('photo')->store('authors', 'public');
        }

        $author->save();

        return redirect()->route('admin.authors.index')
            ->with('success', 'Author updated.');
    }

    public function show(Author $author)
    {
        return view('admin.authors.show', compact('author'));
    }

    /**
     * Remove the specified author from storage.
     */
    public function destroy(Author $author)
    {
        if ($author->photo_path) {
            Storage::disk('public')->delete($author->photo_path);
        }

        $author->delete();

        return redirect()->route('admin.authors.index')
            ->with('success', 'Author deleted.');
    }
}
