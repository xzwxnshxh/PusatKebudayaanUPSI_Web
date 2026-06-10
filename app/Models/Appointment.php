<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $table = 'appointments';

    public $timestamps = false;

    protected $fillable = [
        'client_name',
        'phone',
        'phone_number',
        'client_type',
        'matric_no',
        'programme',
        'pickup_date',
        'return_date',
        'purpose',
        'status',
        'user_status',
        'notes',
        'appointment_confirmed_on',
        'appointment_start_time',
        'appointment_end_time',
        'stock_deducted',
        'created_at',
    ];
}