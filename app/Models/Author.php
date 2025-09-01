<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Author extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'bio',
        'writing_journey',
        'photo_path',
        'social_links',
    ];

    protected $casts = [
        'social_links' => 'array',
    ];

    // Use slug for route-model binding (optional later)
    public function getRouteKeyName()
    {
        return 'slug';
    }

    // Auto-generate slug if not provided
    protected static function booted()
    {
        static::creating(function ($author) {
            if (empty($author->slug) && !empty($author->name)) {
                $author->slug = Str::slug($author->name);
            }
        });
    }

    // Placeholder relation for later
    public function books()
    {
        return $this->hasMany(Book::class);
    }
}
