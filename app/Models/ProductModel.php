<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\BasketModel;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'product_id';
    protected $fillable = ['product_secret_id', 'product_name', 'product_description', 'product_price', 'product_image', 'category_id'];
    public $timestamps = false;

    public function category()
    {
        return $this->belongsTo(CategoryModel::class, 'category_id', 'category_id');
    }

    public function sepet()
    {
        return $this->belongsTo(SepetModel::class, 'product_id', 'product_id');
    }

    public function variations()
    {
        return $this->hasMany(VariationModel::class, 'product_id', 'product_secret_id');
    }
}
