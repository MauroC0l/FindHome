<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Marketplace;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'marketplace_id',
        'user_id',
        'amount',
        'status',
        'payment_id',
        'payer_id',
        'payment_method',
        'payment_date',
    ];

    public function marketplace()
    {
        return $this->belongsTo(Marketplace::class);
    }


}
