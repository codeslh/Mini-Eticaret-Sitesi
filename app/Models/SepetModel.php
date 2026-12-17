<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\OrderModel;

class SepetModel extends Model
{
    protected $table = 'sepet';
    protected $primaryKey = 'sepet_id';

    protected $fillable = [
        'user_id',
        'product_id',
        'variation_id',
        'sepet_secret_id',
        'sepet_sum',
        'product_total_price',
    ];

    public $timestamps = false;

    public function user()
    {
        return $this->belongsTo(UserModel::class, 'user_id', 'user_id');
    }

    public function product()
    {
        return $this->belongsTo(ProductModel::class, 'product_id', 'product_id');
    }

    public function variation()
    {
        return $this->belongsTo(VariationModel::class, 'variation_id', 'variation_id');
    }

    public function orders(){
        return $this->hasMany(OrderModel::class, 'order_sepet_id', 'sepet_secret_id');
    }
}
