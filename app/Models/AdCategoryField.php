<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdCategoryField extends Model
{
    protected $table = 'ad_category_fields';

    protected $fillable = [
        'category_name',
        'sub_type',
        'field_label',
        'field_name',
        'field_type',
        'options',
        'placeholder',
        'is_required',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'options'     => 'array',
        'is_required' => 'boolean',
        'is_active'   => 'boolean',
    ];
}