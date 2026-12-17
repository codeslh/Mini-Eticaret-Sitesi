<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockModel extends Model
{
    protected $table = 'stock';
    protected $primaryKey = 'stock_id';
    public $timestamps = false;
    protected $fillable = ['variation_id', 'adet'];

    public function variation()
    {
        return $this->belongsTo(VariationModel::class, 'variation_id', 'variation_id');
    }
}
