<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryModel extends Model
{
    protected $table = 'categories';
    protected $primaryKey = 'category_id';
    protected $fillable = ['category_secret_id', 'category_name'];
    public $timestamps = false;

    public function products()
    {
        return $this->hasMany(ProductModel::class, 'category_id', 'category_id');
    }

    public function variations()
    {
        return $this->hasMany(VariationModel::class, 'category_id', 'category_id');
    }
}
