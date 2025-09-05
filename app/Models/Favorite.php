<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Marketplace;

class Favorite extends Model
{
    use HasFactory;

    protected $fillable = [
        'marketplace_id',
        'user_id'
    ];

    public function marketplace(){
        return $this->belongsTo(Marketplace::class);
    }

}
