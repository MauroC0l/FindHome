<?php

namespace App\Models;

use App\Models\Housecarousel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class House extends Model
{
    use HasFactory;

    protected $fillable = [
        'foto',
        'indirizzo',
        'citta',
        'descrizione',
        'mq',
        'n_stanze',
        'n_bagni',
        'prezzo',

        'libera_da',
        'n_stanze_libere',
        'posto_auto',
        'giardino',
        'cantina',
        'soffitta',
        'terrazzo',
        'ascensore',
        

        'user_id'

    ];


    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function housecarousels()
    {
        return $this->hasMany(Housecarousel::class)->orderBy('position', 'asc');
    }

}
