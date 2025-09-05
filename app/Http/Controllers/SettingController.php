<?php

namespace App\Http\Controllers;

use App\Models\Marketplace;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class SettingController extends Controller
{
    // controller per la gestione delle impostazioni dell'utente
    public function settings()
    {
        $user = auth()->user();
        return view('settings', compact('user'));
    }

    public function update(Request $request, User $user)
    {

        if($request->has('password')){
            // se nella richiesta viene cambiata la password, faccio una validazione
            // e poi la salvo nel database
            $request->validate([
                'password' => 'required|string|min:8|confirmed',
            ]);

            if($request->input('password') != $request->input('password_confirmation')){
                return redirect()->route('settings')->with('error', 'Le password non coincidono');
            }

            // devo controllare che la vecchia password sia corretta (ma è criptata, quindi devo fare un controllo con bcrypt)
            if(!password_verify($request->input('old_password'), $user->password)){
                return redirect()->route('settings')->with('error', 'La vecchia password non è corretta');
            }

            if($request->input('old_password') == $request->input('password')){
                return redirect()->route('settings')->with('error', 'La nuova password non può essere uguale a quella vecchia');
            }

            $user->password = bcrypt($request->input('password'));
            $user->save();
        }


        if($request->has('telefono')){
            // se nella richiesta viene cambiato il telefono, faccio una validazione con una regex
            // e poi lo salvo nel database
            $telefono = $request->input('telefono');

            if (empty($telefono)) {
                return redirect()->route('settings')->with('error', 'Inserisci un numero di telefono valido');
            } elseif ( !preg_match('/^[0-9]{10}+$/', $telefono) ) {
                // fa un controllo sul formato del numero di telefono che deve essere composto da 10 cifre
                return redirect()->route('settings')->with('error', 'Inserisci un numero di telefono valido');
            }

            $user->telefono = $telefono;
            $user->save();
        }

        return redirect()->route('settings')->with('success', 'Impostazioni aggiornate con successo');
    }
    
}
