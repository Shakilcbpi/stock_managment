<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    //
    protected $fillable = [
        'name',
        'sku',
        'purchase_price',
        'sale_price',
        'stock_qty',
        'status'
    ];

   
}
