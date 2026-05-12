<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductHistory extends Model
{
    use HasFactory;

    protected $fillable = ['product_id', 'user_name', 'description', 'ticket', 'assigned_at', 'returned_at', 'applied_by'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
