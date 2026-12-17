<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SliderModel extends Model
{
    protected $table = 'slider';
    protected $primaryKey = 'slider_id';
    protected $fillable = ['slider_secret_id', 'slider_title', 'slider_description', 'slider_photo'];
    public $timestamps = false;
}
