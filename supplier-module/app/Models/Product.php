<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** 这里只用来计算每个 supplier 有几个产品 */
class Product extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'productID';
    public $timestamps = false;
}
