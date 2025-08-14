<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'qty', 'price', 'stock_value', 'user_id', 'image', 'image_hash'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
