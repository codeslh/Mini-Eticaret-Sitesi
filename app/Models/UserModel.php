<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;


use Illuminate\Database\Eloquent\Model;
use App\Models\PermGroupModel;
use App\Models\BasketModel;
use App\Models\OrderModel;

class UserModel extends Authenticatable
{
    protected $table = 'users';
    protected $primaryKey = 'user_id';
    protected $fillable = [
        'user_secret_id',
        'user_mail',
        'user_name',
        'password',
        'role_id',
        'permission_id'
    ];
    public $timestamps = false;


    public function sepet()
    {
        return $this->belongsTo(SepetModel::class, 'sepet_id', 'sepet_id');
    }

    public function UserToBasket(){
        return $this->belongsTo(BasketModel::class, 'user_id', 'user_id');
    }

    public function rolegr()
    {
        return $this->belongsTo(PermGroupModel::class, 'role_id', 'group_secret_id');
    }

    public function UserToOrder()
    {
        return $this->belongsTo(OrderModel::class, 'user_id', 'user_id');
    }
}
