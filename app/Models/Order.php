<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'total',
        'status',
        'payment_method',
        'shipping_address',
    ];

    protected $casts = [
        'total' => 'decimal:2',
        'shipping_address' => 'array',
    ];

    // Relaciones
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Helpers
    public function isPending()
    {
        return $this->status === 'pendiente';
    }

    public function isPaid()
    {
        return $this->status === 'pagado';
    }

    public function isDelivered()
    {
        return $this->status === 'entregado';
    }

    public function isCancelled()
    {
        return $this->status === 'cancelado';
    }
}
