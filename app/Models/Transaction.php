<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'magazine_id',
        'payment_status',
        'payment_method',
        'quantity',
        'admin_fee',
        'total_price',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function magazine()
    {
        return $this->belongsTo(Magazine::class);
    }

    public function getFormattedTotalAttribute()
    {
        return 'Rp ' . number_format($this->total_price, 0, ',', '.');
    }

    public function scopeStatus($query, $status)
    {
        return $query->where('payment_status', $status);
    }

    public function category()
    {
        return $this->hasOneThrough(Category::class, Magazine::class, 'id', 'id', 'magazine_id', 'category_id');
    }
}
