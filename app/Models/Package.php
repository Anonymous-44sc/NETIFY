<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $table = 'internet_packages';
    
    protected $fillable = [
        'package_name',
        'speed_mbps',
        'price',
        'duration',
        'quota_gb',
        'quota_unit',
        'type',
        'description',
        'features',
        'is_active',
        'is_public',
        'sort_order',
        'assigned_user_id'
    ];

    protected $casts = [
        'features' => 'array',
        'is_active' => 'boolean'
    ];

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function getFormattedPriceAttribute()
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function getSpeedWithUnitAttribute()
    {
        return $this->speed_mbps . ' Mbps';
    }
}