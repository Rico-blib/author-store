<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'role',
        'message',
        'photo_path',
        'is_visible',
        'position',
    ];

    protected $casts = [
        'is_visible' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function photoUrl(): ?string
    {
        return $this->photo_path ? asset('storage/' . $this->photo_path) : null;
    }

    // scope for visible testimonials
    public function scopeVisible($query)
    {
        return $query->where('is_visible', true)->orderByDesc('position')->orderByDesc('created_at');
    }
}
