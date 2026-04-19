<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'package_id',
        'status',
        'start_date',
        'end_date',
        'ip_address',
        'router_id',
        'bandwidth_usage',
        'data_limit',
        'installation_address',
        'installation_date',
        'monthly_fee',
        'notes'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'installation_date' => 'date',
        'monthly_fee' => 'decimal:2',
        'bandwidth_usage' => 'decimal:2',
        'data_limit' => 'decimal:2'
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function bills()
    {
        return $this->hasMany(Bill::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeSuspended($query)
    {
        return $query->where('status', 'suspended');
    }

    // Attribute untuk sisa data
    public function getRemainingDataAttribute()
    {
        if (!$this->data_limit) return null;
        return max(0, $this->data_limit - $this->bandwidth_usage);
    }

    // Attribute untuk persentase penggunaan
    public function getUsagePercentageAttribute()
    {
        if (!$this->data_limit || $this->data_limit == 0) return 0;
        return min(100, ($this->bandwidth_usage / $this->data_limit) * 100);
    }

    // Cek apakah service aktif
    public function getIsActiveAttribute()
    {
        return $this->status === 'active';
    }

    // Cek apakah service expired
    public function getIsExpiredAttribute()
    {
        if (!$this->end_date) return false;
        return now()->greaterThan($this->end_date);
    }
}