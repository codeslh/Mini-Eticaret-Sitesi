<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\UserModel;
use App\Models\ReturnOrderModel;

class BasketModel extends Model
{
    protected $table = 'order_basket';
    protected $primaryKey = 'basket_id';
    protected $fillable = ['basket_secret_id','order_number','basket_number','product_secret_id','user_id','prod_piece','product_name','product_photo','product_price','product_total_price','product_sum','product_description','product_category','product_variation'];


    public function BasketToUser()
    {
        return $this->belongsTo(UserModel::class, 'user_id', 'user_id');
    }

    public function basketToReturn(){
        return $this->belongsTo(ReturnOrderModel::class,'basket_id','basket_id');
    }

    public function basketsToOrder()
    {
        return $this->belongsTo(OrderModel::class, 'order_number', 'order_number');
    }
}
