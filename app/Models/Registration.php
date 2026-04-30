<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    protected $table = 'registrations';
    protected $fillable = [
        'store_code',
        'store_key',
        'store_name',
        'mall',
        'contact_name',
        'email',
        'password',
        'approval_status',
        'approved_at',
        'account_status',
        'approved_by',
    ];

    public function user()
    {
        return $this->hasOne(User::class, 'registration_id');
    }
}
