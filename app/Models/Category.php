<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $table = 'category';
    protected $primaryKey = 'id_category';

    protected $fillable = [
        'category_name',
        'description',
    ];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'id_category');
    }
}
