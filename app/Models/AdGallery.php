<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdGallery extends Model
{
    protected $table = 'ads_gallery';

    protected $fillable = ['ad_id','image','sort_order'];

    public function ad()
    {
        return $this->belongsTo(Ad::class, 'ad_id');
    }

    public function getImageUrlAttribute()
    {
        return asset('storage/' . $this->image);
    }
}