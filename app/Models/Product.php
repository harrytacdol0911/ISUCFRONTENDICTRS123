<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products_table';

    protected $fillable = [
        'product_name',
        'quantity',
        'price',
        'image',
        'user_id',
    ];
}