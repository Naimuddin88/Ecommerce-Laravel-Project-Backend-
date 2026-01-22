<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class ProductSize extends Model
{
    use HasFactory;


    protected $fillable = [
        'product_id',
        'size',
        'image',
        'qty',
        'price',
    ];
    protected $appends = ['image_url'];

    // ...existing code...
    public function getImageUrlAttribute()
    {
        $image = $this->attributes['image'] ?? null;

        if (empty($image)) {
            return '';
        }

        return asset('uploads/products/small/' . $image);
    }

    public function size()
    {
        return $this->belongsTo(Size::class, 'size_id');
    }
}
