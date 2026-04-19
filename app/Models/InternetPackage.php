<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InternetPackage extends Model
{
    use HasFactory;

    protected $table = 'internet_packages';

    protected $fillable = [
        'package_name',
        'speed_mbps',
        'price',
        'description',
        'is_active'
    ];
}