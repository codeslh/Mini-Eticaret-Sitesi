<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Models\OrderModel;

class SiteUserModel extends Authenticatable
{
    protected $table = 'site_user';

    protected $primaryKey = 'user_id';

    public $timestamps = false;

    protected $fillable = [
        'user_secret_id',
        'user_phone',
        'user_name',
        'user_mail',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    public function getAuthPassword()
    {
        return $this->password;
    }
    public function SiteUserToOrder()
    {
        return $this->belongsTo(OrderModel::class, 'user_id', 'user_id');
    }

}

