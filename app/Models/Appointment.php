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
        'user_status',
        'matric_no',
        'programme',
        'staff_no',
        'ptj',
        'pickup_date',
        'return_date',
        'actual_return_date',
        'purpose',
        'status',
        'notes',
        'appointment_confirmed_on',
        'appointment_date_confirmed_on',
        'appointment_start_time',
        'appointment_end_time',
        'stock_deducted',
        'stock_returned',
        'payment_status',
        'total_price',
        'price',
        'invoice_url',
        'invoice_file',
        'admin_note',
        'completion_notes',
        'completed_on',
        'cancelled_on',
        'hidden_from_appointment_management',
        'hidden_from_appointment_record',
        'hidden_from_rental_record',
        'created_at',
        'updated_at',
    ];
}
