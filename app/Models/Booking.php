<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'booking_type',
        'booked_by',
        'related_to',
        'related_id',
        'measures',
        'customer_name',
        'address',
        'phone_number',
        'booking_date',
        'time_slot',
        'notify_sms',
        'notify_whatsapp',
        'notify_email',
        'description',
        'attachments',
        'status'
    ];
    
   public function assignees()
    {
        return $this->belongsToMany(User::class, 'booking_assignees');
    }

    public function bookedBy()
    {
        return $this->belongsTo(User::class, 'booked_by');
    }

}
