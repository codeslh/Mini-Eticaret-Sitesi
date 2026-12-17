<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\PermsModel;
use App\Models\UserModel;

class PermGroupModel extends Model
{
    protected $table = 'permission_groups';
    protected $primaryKey = 'id';
    protected $fillable = ['group_secret_id', 'group_name'];
    public $timestamps = false;

    public function permissions()
    {
        return $this->belongsToMany(
            PermsModel::class,
            'group_permissions',
            'group_secret_id',
            'perm_secret_id',
            'group_secret_id',
            'perm_secret_id'
        );
    }

    public function rolegroup()
    {
        return $this->hasMany(UserModel::class, 'role_id', 'group_secret_id');
    }
}