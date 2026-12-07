<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $table = 'reviews';

    protected $fillable = [
        'product_id',
        'ad_id',
        'user_id',
        'name',
        'customer_name',
        'rating',
        'comment',
        'review',
        'message',
        'variation',
        'size',
        'variant',
        'status',
    ];

    protected $casts = [
        'rating' => 'integer',
        'product_id' => 'integer',
        'ad_id' => 'integer',
        'user_id' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }

    public function product()
    {
        return $this->belongsTo(\App\Models\Product::class, 'product_id');
    }
}