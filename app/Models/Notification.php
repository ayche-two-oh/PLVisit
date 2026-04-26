<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'visitor_id',
        'title',
        'message',
        'reference_id',
        'qr_code',
        'is_read',
        'is_popup_shown'
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'is_popup_shown' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function visitor()
    {
        return $this->belongsTo(\App\Models\Visitor::class, 'visitor_id');
    }
}
