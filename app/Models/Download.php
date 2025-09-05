<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Marketplace;


class Download extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'marketplace_id',
    ];

    public function marketplace()
    {
        return $this->belongsTo(Marketplace::class);
    }


}
