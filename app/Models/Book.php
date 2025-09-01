<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'cover_path',
        'ebook_path',
        'sample_path',
        'price',
        'sale_price',
        'stock',
        'is_published',
        'published_at',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    // Accessor for effective price (uses sale if available)
    public function getEffectivePriceAttribute()
    {
        return $this->sale_price ?? $this->price;
    }

    public function getDownloadUrlAttribute()
    {
        return route('books.download', $this);
    }
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
