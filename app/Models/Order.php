<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'rice_item_id',
        'quantity_kg',
        'total_cost'
    ];

    public function riceItem()
    {
        return $this->belongsTo(RiceItem::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}