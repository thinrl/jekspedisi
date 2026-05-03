<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'email', 'email_verified_at', 'password',
        'address', 'city', 'phone', 'photo'
    ];

    protected $hidden = ['password'];

    public function shipmentsAsSender()
    {
        return $this->hasMany(Shipment::class, 'sender_id');
    }

    public function shipmentsAsReceiver()
    {
        return $this->hasMany(Shipment::class, 'receiver_id');
    }
}
