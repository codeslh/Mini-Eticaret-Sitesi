<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\PageAuthModel;

class RouteModel extends Model
{
    protected $table = "routes";
    protected $primaryKey = 'route_id';
    protected $fillable = ['route_secret_id', 'route_name'];
    public $timestamps = false;

    public function pages() {
        return $this->hasMany(PageAuthModel::class, 'route_id', 'route_secret_id');
    }
}
