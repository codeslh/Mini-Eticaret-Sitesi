<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\PermsModel;
use App\Models\RouteModel;

class PageAuthModel extends Model
{
    protected $table = "page_auth";
    protected $primaryKey = 'page_id';
    protected $fillable = ['auth_id', 'route_id', 'page_name', 'page_secret_id'];
    public $timestamps = false;

    public function perms() {
        return $this->belongsTo(PermsModel::class, 'auth_id', 'perm_secret_id');
    }

    public function route()
    {
        return $this->belongsTo(RouteModel::class, 'route_id', 'route_secret_id');
    }
}
