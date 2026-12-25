<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class SupportTicket extends Model
{
    use HasUuids;

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'category',
        'message',
        'status',
        'admin_note',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
