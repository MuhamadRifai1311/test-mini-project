<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'category_id',
        'code',
        'is_active',
        'user_created_id',
        'img_url'
    ];

    public function Category()
    {
        return $this->belongsTo(Categories::class);
    }
}
