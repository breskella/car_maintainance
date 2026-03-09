<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeleteRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'status',
    ];

    /**
     * The customer who made the request.
     */
    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }
}
