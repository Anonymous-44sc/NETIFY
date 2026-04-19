<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email', 
        'password',
        'pin',
        'phone',
        'nik',
        'birth_date',
        'gender',
        'address',
        'role',
        'profile_picture',
        'preferences'
    ];

    protected $hidden = [
        'password',
        'pin',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'birth_date' => 'date',
        'preferences' => 'array',
    ];

    // Relationships
    public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function bills()
    {
        return $this->hasManyThrough(Bill::class, Service::class);
    }

    public function supportTickets()
    {
        return $this->hasMany(SupportTicket::class);
    }

    public function customPackages()
    {
        return $this->hasMany(Package::class, 'assigned_user_id');
    }

    // **TAMBAHKAN** relationship untuk active service (Eloquent relationship)
    public function activeService()
    {
        return $this->hasOne(Service::class)->where('status', 'active');
    }

    // **TAMBAHKAN** accessor untuk active service
    public function getActiveServiceAttribute()
    {
        return $this->activeService()->first();
    }

    // **TAMBAHKAN** method untuk pending service
    public function getHasPendingServiceAttribute()
    {
        return $this->services()->where('status', 'pending')->exists();
    }

    // **TAMBAHKAN** accessor untuk has_service
    public function getHasServiceAttribute()
    {
        return $this->services()->exists();
    }

    // **TAMBAHKAN** accessor untuk service_count
    public function getServiceCountAttribute()
    {
        return $this->services()->count();
    }

    // **TAMBAHKAN** accessor untuk is_active (karena tidak ada kolom di DB)
    public function getIsActiveAttribute()
    {
        // Jika tidak ada kolom is_active, kita anggap user aktif jika email verified
        return $this->email_verified_at !== null;
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isCustomer()
    {
        return $this->role === 'customer';
    }

    // Accessor untuk format phone
    public function getFormattedPhoneAttribute()
    {
        if (!$this->phone) return null;
        
        $phone = preg_replace('/[^0-9]/', '', $this->phone);
        if (strlen($phone) >= 10) {
            return substr($phone, 0, 4) . '-' . substr($phone, 4, 4) . '-' . substr($phone, 8);
        }
        return $this->phone;
    }

    // Accessor untuk umur
    public function getAgeAttribute()
    {
        if (!$this->birth_date) return null;
        
        return now()->diffInYears($this->birth_date);
    }

    public function paymentMethods()
    {
        return $this->hasMany(PaymentMethod::class);
    }
}