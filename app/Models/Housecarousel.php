<?php 

namespace App\Models;

use App\Models\House;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Housecarousel extends Model
{
    use HasFactory;

    protected $fillable = [
        'house_id',
        'img_path',
        'position',
    ];

    public function house(): BelongsTo
    {
        return $this->belongsTo(House::class);
    }
}

