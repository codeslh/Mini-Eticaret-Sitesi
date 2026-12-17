<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\BasketModel;
use App\Models\ReturnTypeModel;
use App\Models\ReturnStateModel;

class ReturnOrderModel extends Model
{
    protected $table = 'return_order';
    protected $primaryKey = 'return_id';
    protected $fillable = ['return_number','basket_id','user_id','return_secret_id','type_id','state_id','return_description'];

    public function returnToBasket(){
        return $this->belongsTo(BasketModel::class,'basket_id','basket_id');
    }

    public function RetOrderToReturn(){
        return $this->belongsTo(ReturnTypeModel::class,'type_id','type_id');
    }

    public function RetOrderToState(){
        return $this->belongsTo(ReturnStateModel::class,'state_id','state_id');
    }
}
