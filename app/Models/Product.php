<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{

    protected $table = 'products';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        "id",
        "title",
        "slug",
        "price",
        "selling_price",
        "sku",
        "category_id",
        "subcategory_id",
        "subchildcategory_id",
        "image",
        "images",
        "type",
        "hover_image",
        "is_featured",
        "is_popular",
        "details",
        "description",
        "meta_title",
        "meta_description",
        "meta_keywords",
        "is_enable",
        "created_at",
        "updated_at",
        // ===== MEASUREMENT - GENERIC =====
        // shoes / cloth / perfume / kuch bhi - sab isi se chalega
        "measure_enabled",
        "measure_type",
        "measure_title",
        "measure_text",
        "measure_image",
        "measure_unit",
        "measure_data",
        "measure_min",
        "measure_max",
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        "measure_enabled" => "boolean",
        "measure_data" => "array",
        "measure_min" => "float",
        "measure_max" => "float",
    ];

    // Relationship to itself for parent-child relationship
    public function variations()
    {
        return $this->hasMany(Variation::class, 'product_id');
    }

     // Relationship to itself for parent-child relationship
     public function collection()
     {
         return $this->hasMany(ProductCollection::class, 'product_id');
     }

    // ===== MEASUREMENT HELPERS - GENERIC =====
    public function hasMeasure()
    {
        return (bool) $this->measure_enabled && !empty($this->measure_data);
    }

    public function getMeasureData()
    {
        if (is_array($this->measure_data)) {
            return $this->measure_data;
        }
        if (is_string($this->measure_data) && !empty($this->measure_data)) {
            return json_decode($this->measure_data, true) ?: [];
        }
        return [];
    }

    public function getMeasureTitle()
    {
        return $this->measure_title ?: 'Size & Measurement Guide';
    }

    public function getMeasureText()
    {
        return $this->measure_text ?: 'Measure and match with the chart below.';
    }

    public function getMeasureUnit()
    {
        return $this->measure_unit ?: 'CM';
    }

    function generateAttributeCombinations($atts) {

        $attributes = [];
        foreach ($atts as $key => $value) {
            $patr = Attribute::where('id',$key)->first();
            $pval = Value::whereIn('id',$value)->get()->toArray();
            if($patr){
                $patr = $patr->toArray();
                $patr['values'] = $pval;
                array_push($attributes,$patr);
            }
        }

        $result = [[]]; // Initialize with an empty combination
        
        foreach ($attributes as $attribute) {
            $currentResult = [];
    
            foreach ($result as $item) {
                foreach ($attribute['values'] as $value) {
                    $currentResult[] = array_merge($item, [ $value]);
                }
            }
    
            $result = $currentResult;
        }
    
        return $result;
    }

    public function get_images()
{
    return Filemanager::whereIn('id', array_map('intval', explode(',', $this->images)))->get();
}

    public function get_gallery()
    {  

        $img = explode(',',$this->images);
        foreach ($this->variations->pluck('image')->toArray() as $val) {
            array_push($img,$val);
        }

        return Filemanager::whereIn('id',array_map('intval',$img))->get();
    }

    public function get_thumbnail()
    {   
        return $this->belongsTo(Filemanager::class, 'image');
    }

    public function get_hover_image()
    {
        return $this->belongsTo(Filemanager::class, 'hover_image');
    }

    public function get_category()
    {
        return Category::where('id',$this->category_id)->first();
        
    }

   
}