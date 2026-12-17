<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\ReturnOrderModel;

class ReturnTypeModel extends Model
{
    protected $table = 'return_type';
    protected $primaryKey = 'type_id';
    protected $fillable = ['type_name','type_secret_id'];
    public $timestamps = false;

    public function returnToRetOrder(){
        return $this->hasMany(ReturnOrderModel::class,'type_id','type_id');
    }
}
