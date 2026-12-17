<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\PageAuthModel;
use App\Models\PermGroupModel;

class PermsModel extends Model
{
    protected $table = "perms";
    protected $primaryKey = 'id';
    protected $fillable = ['perm_name', 'perm_secret_id'];
    public $timestamps = false;

    public function groups()
    {
        return $this->belongsToMany(
            PermGroupModel::class,
            'group_permissions',
            'perm_secret_id',
            'group_secret_id',
            'perm_secret_id',
            'group_secret_id'
        );
    }

    public function page()
    {
        return $this->belongsTo(PageAuthModel::class, 'auth_id', 'perm_secret_id');
    }
}