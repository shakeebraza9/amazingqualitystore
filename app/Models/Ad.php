<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ad extends Model
{
    protected $fillable = [
        'user_id','title','category','price','phone','city',
        'description','details','image','status',
    ];

    protected $casts = [
        'details' => 'array',
        'price'   => 'decimal:2',
    ];

    public function gallery()
    {
        return $this->hasMany(AdGallery::class, 'ad_id')->orderBy('sort_order');
    }

    public function getCoverUrlAttribute()
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }
}