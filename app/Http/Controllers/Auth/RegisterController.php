<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        // se il ruolo è studente faccio un controllo sulla mail che finisca con @edu.qualcosa.it
        if ($data['ruolo'] == 'studente')


            // faccio la validazione dei dati inseriti, se la mail non finisce con @edu.qualcosa.it non posso registrare l'utente
            // ritorno un errore in italiano (anche per le password che non coincidono)
            return Validator::make($data, [
                'name' => ['required', 'string', 'max:255'],
                'cognome' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users', 'regex:/@edu\./'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
                'ruolo' => ['string', 'max:255'],
                'portafoglio' => ['numeric'],
                'crediti' => ['integer'],
                'telefono' => ['string', 'max:10'],
            ], [
                'email.regex' => 'La mail deve essere un\'email universitaria',
                'email.unique' => 'Questa mail è già stata utilizzata',
                'password.confirmed' => 'Le password non coincidono',
                'password.min' => 'La password deve essere di almeno 8 caratteri'
            ]);


        else {
            return Validator::make($data, [
                'name' => ['required', 'string', 'max:255'],
                'cognome' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
                'ruolo' => ['string', 'max:255'],
                'portafoglio' => ['numeric'],
                'crediti' => ['integer'],
                'telefono' => ['string', 'max:10'],
            ], [
                'email.regex' => 'L\'email deve essere una mail valida',
                'email.unique' => 'Questa mail è già stata utilizzata',
                'password.confirmed' => 'Le password non coincidono',
                'password.min' => 'La password deve essere di almeno 8 caratteri'
            ]);
        }  
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'cognome' => $data['cognome'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'ruolo' => $data['ruolo'],
            'portafoglio' => 0.00,
            'crediti' => 0,
            'telefono' => '',
        ]);
    }

    /* Vista per scegliere il ruolo */
    public function roleSelect()
    {
        return view('auth.roleselect');
    }


    /* Vista per registrare un utente come studente */
    public function studentRegisterForm()
    {
        return view('auth.registerstudent');
    }

    /* Vista per registrare un utente come non studente */
    public function nonStudentRegisterForm()
    {
        return view('auth.registernonstudent');
    }
}
