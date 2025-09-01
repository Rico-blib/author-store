<?php
namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Support\Facades\Storage;

class BookDownloadController extends Controller
{
    public function download(Book $book)
    {
        $user = auth()->user();

        // ✅ Check if the user purchased this book
        $hasPurchased = $user->orders()
            ->where('status', 'paid')
            ->whereHas('items', function ($q) use ($book) {
                $q->where('book_id', $book->id);
            })
            ->exists();

        if (! $hasPurchased) {
            abort(403, 'You do not have access to this ebook.');
        }

        // ✅ Check file exists
        if (! $book->ebook_path || ! Storage::disk('ebooks')->exists($book->ebook_path)) {
            abort(404, 'Ebook not available.');
        }

        // ✅ Stream file securely
        return Storage::disk('ebooks')->download($book->ebook_path, $book->slug . '.pdf');
    }
}
