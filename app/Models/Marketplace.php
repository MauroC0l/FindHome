<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Marketplace extends Model
{
    use HasFactory;

    protected $fillable = [
        'titolo',
        'autore',
        'department_id',
        'course_id',
        'corso',
        'prezzo',
        'isbn',
        'descrizione',
        'tipo',
        'stato',
        'lingua',
        'immagine',
        'hidden',
        'user_id'
    ];


    // funzione che determina la relazione tra la tabella marketplace e la tabella users
    // un marketplace (un file caricato) appartiene ad un utente
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // funzione che determina la relazione tra la tabella marketplace e la tabella courses
    // un marketplace (un file caricato) appartiene ad un corso
    public function course()
    {
        return $this->belongsTo(Course::class);
    }


}
