<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class product_order_saves extends Model
{
    use HasFactory;
     protected $fillable = [
        'product_id',  // Ensure correct column name
        'ptd_box',
        'qty_box',
        'qty_pieces',
        'distributor_id',
        'total_value',
        'emp_id',
        'product_name',
        'packing',
        'status',
        'created_at',
        'updated_at'
    ];
}
