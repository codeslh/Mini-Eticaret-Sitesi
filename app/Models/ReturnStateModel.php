<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\ReturnOrderModel;

class ReturnStateModel extends Model
{
    protected $table = 'return_state';
    protected $primaryKey = 'state_id';
    protected $fillable = ['state_secret_id', 'state_name'];
    public $timestamps = false;

    public function RetStateToRetOrder(){
        return $this->hasMany(ReturnOrderModel::class,'state_id','state_id');
    }
}
