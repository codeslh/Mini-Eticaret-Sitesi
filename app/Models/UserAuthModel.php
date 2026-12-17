<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserAuthModel extends Model
{
    protected $table = "user_auth";
    protected $primaryKey = 'id';
    protected $fillable = ['user_id','auth_id','status','auth_secret_id'];
    public $timestamps = false;
}
