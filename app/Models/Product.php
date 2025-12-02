<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'image', 'price', 'description'];

    protected $casts = [
        'price' => 'float',
    ];
    
    public function favourites()
    {
        return $this->hasMany(\App\Models\Favourite::class);
    }

    public function isFavourite()
    {
        if (!auth()->check()) {
            return false;
        }

        return $this->favourites()
            ->where('user_id', auth()->id())
            ->exists();
    }

    public function scopeCategory($query, $category)
    {
        return $query->where('category', $category);
    }
}
