<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiceItem extends Model
{
    protected $fillable = [
        'name',
        'price_per_kg',
        'stock_qty',
        'description'
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}