<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\BasketModel;

class VariationModel extends Model
{
    protected $table = 'variation';
    protected $primaryKey = 'variation_id';
    protected $fillable = ['variation_secret_id', 'variation_value', 'variation_type_id','product_id'];
    public $timestamps = false;

    public function category()
    {
        return $this->belongsTo(CategoryModel::class, 'category_id', 'category_id');
    }

    public function sepet()
    {
        return $this->belongsTo(SepetModel::class, 'sepet_id', 'sepet_id');
    }

    public function VariationToBasket(){
        return $this->belongsTo(BasketModel::class, 'variation_id', 'variation_secret_id');
    }

    public function product()
    {
        return $this->belongsTo(ProductModel::class, 'product_id', 'product_id');
    }

    public function stock()
    {
        return $this->hasMany(StockModel::class, 'variation_id', 'variation_id');
    }
}
