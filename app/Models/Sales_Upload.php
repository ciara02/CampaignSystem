<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sales_Upload extends Model
{
    protected $table = 'sales_upload';
    protected $fillable = [
        'registration_id',
        'sales_date',
        'or_number',
        'reference_no',
        'sales_amount',
        'attachment',
        'submission_status',
        'approval_status'
    ];

    public function registration()
    {
        return $this->belongsTo(Registration::class);
    }
}
