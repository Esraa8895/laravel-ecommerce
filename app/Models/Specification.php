<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Specification extends Model
{
    protected $fillable = ['name', 'category_id', 'type'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function specValues()
    {
        return $this->hasMany(ProductSpecValue::class);
    }
}
