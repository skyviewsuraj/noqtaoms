<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'order_number', 'order_date', 'customer_name', 'customer_mobile',
        'driver_id', 'notes', 'subtotal', 'grand_total',
        'status', 'created_by', 'updated_by',
    ];

    protected $casts = [
        'order_date' => 'date',
        'subtotal' => 'decimal:2',
        'grand_total' => 'decimal:2',
    ];

    const STATUS_LABELS = [
        'pending'    => ['label' => 'Pending',    'class' => 'warning'],
        'confirmed'  => ['label' => 'Confirmed',  'class' => 'info'],
        'processing' => ['label' => 'Processing', 'class' => 'primary'],
        'delivered'  => ['label' => 'Delivered',  'class' => 'success'],
        'cancelled'  => ['label' => 'Cancelled',  'class' => 'danger'],
    ];

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getStatusBadgeAttribute(): string
    {
        $info = self::STATUS_LABELS[$this->status] ?? ['label' => ucfirst($this->status), 'class' => 'secondary'];
        return '<span class="badge bg-' . $info['class'] . '">' . $info['label'] . '</span>';
    }

    public static function generateOrderNumber(): string
    {
        $prefix = 'ORD-' . date('Ymd') . '-';
        $last = self::withTrashed()
            ->where('order_number', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->first();

        $next = $last ? (intval(substr($last->order_number, -4)) + 1) : 1;
        return $prefix . str_pad($next, 4, '0', STR_PAD_LEFT);
    }

    public function scopeByDriver($query, $driverId)
    {
        return $query->where('driver_id', $driverId);
    }

    public function scopeByDateRange($query, $start, $end)
    {
        return $query->whereBetween('order_date', [$start, $end]);
    }
}
