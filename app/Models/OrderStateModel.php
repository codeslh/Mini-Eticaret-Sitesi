<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\OrderModel;

class OrderStateModel extends Model
{
    protected $table = 'order_state';
    protected $primaryKey = 'state_id';
    protected $fillable = ['state_name','state_secret_id'];
    public $timestamps = false;

    public function OrderToState(){
        return $this->hasMany(OrderModel::class,'state_id','state_id');
    }
}
 