<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VariationTypeModel extends Model
{
    protected $table = 'variation_type';
    protected $primaryKey = 'variation_type_id';
    protected $fillable = ['variation_type_secret_id', 'variation_type_name'];
    public $timestamps = false;
}
