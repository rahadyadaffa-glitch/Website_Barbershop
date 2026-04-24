<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Appointment extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'group_id',
        'service_order',
        'customer_name',
        'customer_email',
        'customer_phone',
        'barber_id',
        'service_id',
        'start_time',
        'end_time',
        'total_price',
        'status',
        'order_id',
        'cancelled_at',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    public function barber(): BelongsTo
    {
        return $this->belongsTo(User::class, 'barber_id')->withTrashed();
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function scopeForDay(Builder $query, Carbon $date): Builder
    {
        return $query->whereDate('start_time', $date);
    }

    public function scopeForWeek(Builder $query, Carbon $weekStart): Builder
    {
        return $query->whereBetween('start_time', [
            $weekStart->copy()->startOfDay(),
            $weekStart->copy()->addDays(6)->endOfDay()
        ]);
    }

    public function scopeSearchCustomer(Builder $query, string $term): Builder
    {
        return $query->where(function ($q) use ($term) {
            $q->where('customer_name', 'LIKE', "%{$term}%")
              ->orWhere('customer_email', 'LIKE', "%{$term}%")
              ->orWhere('customer_phone', 'LIKE', "%{$term}%");
        });
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->whereNotIn('status', ['cancelled']);
    }

    protected function isGroupLeader(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->service_order === 1 || is_null($this->group_id),
        );
    }
}
