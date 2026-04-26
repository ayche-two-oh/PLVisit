<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visitor extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'email',
        'phone_number',
        'building',
        'floor_level',
        'office',
        'visit_date',
        'visit_time',
        'purpose',
        'additional_notes',
        'status',
        'reference_id',
        'qr_code',
        'attachment',
        'completed',
        'assigned_office',
        'checked_in_at',
        'checked_out_at',
    ];

    protected $casts = [
        'completed' => 'boolean',
        'visit_date' => 'date',
        'checked_in_at' => 'datetime',
        'approved_at' => 'datetime',
        'checked_out_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}