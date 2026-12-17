<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\UserModel;
use App\Models\OrderStateModel;
use App\Models\SiteUserModel;

class OrderModel extends Model
{
    protected $table = 'orders';
    protected $primaryKey = 'order_id';
    protected $fillable = ['order_secret_id', 'order_total_price', 'order_mail', 'state_id', 'order_number', 'user_id', 'order_name', 'order_gsm', 'order_address', 'bill_name', 'bill_address', 'address_checkbox', 'order_sepet_id'];

    public function OrderToSiteUser()
    {
        return $this->belongsTo(SiteUserModel::class, 'user_id', 'user_id');
    }

    public function OrderToUser()
    {
        return $this->belongsTo(UserModel::class, 'user_id', 'user_id');
    }

    public function baskets()
    {
        return $this->hasMany(BasketModel::class, 'order_number', 'order_number');
    }

    public function stateToOrder()
    {
        return $this->belongsTo(OrderStateModel::class, 'state_id', 'state_id');
    }
}
