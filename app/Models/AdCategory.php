<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdCategory extends Model
{
    protected $table = 'adscategory';

    protected $fillable = [
        'name',
        'slug',
        'is_active',
    ];
}