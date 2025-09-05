<?php 

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\House;
use App\Models\Marketplace;
use App\Models\Board;
use App\Models\City;
use App\Models\Housecarousel;
use App\Models\Department;
use App\Models\Course;

class AdminController extends Controller
{
    // scelta della view in base a ciò che bisogna modificare
    public function index()
    {
        if (!Auth::check() or auth()->user()->ruolo != 'admin') {
            return redirect()->route('welcome');
        }
        return view('admin.index');
    }

    /**
     *  Sezione users con rispettive azioni  
    **/
    public function users(Request $request)
    {
        if (!Auth::check() or auth()->user()->ruolo != 'admin') {
            return redirect()->route('welcome');
        }

        // se viene inserito il nome, il cognome o l'email dell'utente da cercare nella barra di ricerca
        // ritorna solo quell'utente nella tabella
        if ($request->has('cerca')) {
            $users = User::where('name', 'like', '%' . $request->cerca . '%')
                ->orWhere('cognome', 'like', '%' . $request->cerca . '%')
                ->orWhere('email', 'like', '%' . $request->cerca . '%')
                ->get();
            return view('admin.manageusers', compact('users'));
        }

        $users = User::all();
        return view('admin.manageusers', compact('users'));
    }

    public function delete_user($id)
    {
        if (!Auth::check() or auth()->user()->ruolo != 'admin') {
            return redirect()->route('welcome');
        }
        $user = User::find($id);
        $user->delete();
        return redirect()->route('admin.users');
    }

    public function edit_user($id)
    {
        if (!Auth::check() or auth()->user()->ruolo != 'admin') {
            return redirect()->route('welcome');
        }
        $user = User::find($id);
        return view('admin.edituser', compact('user'));
    }

    public function update_user(Request $request, $id)
    {
        if (!Auth::check() or auth()->user()->ruolo != 'admin') {
            return redirect()->route('welcome');
        }
        $user = User::find($id);
        $user->update($request->all());
        return redirect()->route('admin.users');
    }


    
    /**
     *  Sezione case con rispettive azioni
     */ 
    public function houses(Request $request)
    {
        if (!Auth::check() or auth()->user()->ruolo != 'admin') {
            return redirect()->route('welcome');
        }

        // se viene inserito l'indirizzo dell'immobile o la mail del proprietario della casa da cercare nella barra di ricerca
        // ritorna solo quella casa nella tabella
        if ($request->has('cerca')) {
            $houses = House::where('indirizzo', 'like', '%' . $request->cerca . '%')
                ->orWhereHas('user', function ($query) use ($request) {
                    $query->where('email', 'like', '%' . $request->cerca . '%');
                })
                ->get();
            return view('admin.managehouses', compact('houses'));
        }

        // prendo tutte le case con anche il nome e il cognome del proprietario
        $houses = House::with('user')->get();
        return view('admin.managehouses', compact('houses'));
    }

    public function delete_house($id)
    {
        if (!Auth::check() or auth()->user()->ruolo != 'admin') {
            return redirect()->route('welcome');
        }
        $house = House::find($id);
        $house->delete();
        return redirect()->route('admin.houses');
    }

    public function edit_house($id)
    {
        if (!Auth::check() or auth()->user()->ruolo != 'admin') {
            return redirect()->route('welcome');
        }
        $house = House::find($id);
        $cities = City::all();
        $images = Housecarousel::where('house_id', $id)->orderBy('position')->get();
        return view('admin.edithouse', compact('house', 'cities', 'images'));
    }

    public function update_house(Request $request, $id)
    {
        if (!Auth::check() or auth()->user()->ruolo != 'admin') {
            return redirect()->route('welcome');
        }
        $house = House::find($id);
        $house->update($request->all());
        return redirect()->route('admin.houses');
    }







    /**
     *  Sezione marketplace con rispettive azioni
     */ 
    public function market(Request $request)
    {
        if (!Auth::check() or auth()->user()->ruolo != 'admin') {
            return redirect()->route('welcome');
        }

        // se select 'all' e nessuna stringa -> ritorno tutto
        // se select 'libro' e nessuna stringa -> ritorno tutti i libro
        // se select 'appunti' e nessuna stringa -> ritorno tutti gli appunti
        // se select 'all' e stringa -> ritorno tutti gli oggetti che contengono la stringa
        // se select 'libro' e stringa -> ritorno tutti i libri che contengono la stringa
        // se select 'appunti' e stringa -> ritorno tutti gli appunti che contengono la stringa
        if (empty($request->cerca)){
            if ($request->tipo == 'all' or empty($request->tipo)){
                // prendo tutti gli oggetti del marketplace con user e corso associati
                $marketplaces = Marketplace::with('user', 'course')->get();
            }else if ($request->tipo == 'libro'){
                $marketplaces = Marketplace::where('tipo', 'libro')->get();
            }else if ($request->tipo == 'appunti'){
                $marketplaces = Marketplace::where('tipo', 'appunti')->get();
            }
            return view('admin.managemarketplaces', compact('marketplaces'));
        }else{
            if ($request->tipo == 'all' or empty($request->tipo)){
                $marketplaces = Marketplace::where('titolo', 'like', '%' . $request->cerca . '%')
                    // può essere inserita la mail del proprietario dell'oggetto o l'isbn del libro 
                    ->orWhereHas('user', function ($query) use ($request) {
                        $query->where('email', 'like', '%' . $request->cerca . '%');
                    })
                    ->orWhere('isbn', 'like', '%' . $request->cerca . '%')
                    ->get();
            }else if ($request->tipo == 'libro'){
                $marketplaces = Marketplace::where('tipo', 'libro')
                    ->where(function ($query) use ($request) {
                        // può essere inserito il titolo, la mail del proprietario dell'oggetto o l'isbn
                        $query->where('titolo', 'like', '%' . $request->cerca . '%')
                            ->orWhereHas('user', function ($query) use ($request) {
                                $query->where('email', 'like', '%' . $request->cerca . '%');
                            })
                            ->orWhere('isbn', 'like', '%' . $request->cerca . '%');
                    })
                    ->get();
            }else if ($request->tipo == 'appunti'){
                $marketplaces = Marketplace::where('tipo', 'appunti')
                    ->where(function ($query) use ($request) {
                        // può essere inserito il titolo o la mail del proprietario dell'oggetto
                        $query->where('titolo', 'like', '%' . $request->cerca . '%')
                            ->orWhereHas('user', function ($query) use ($request) {
                                $query->where('email', 'like', '%' . $request->cerca . '%');
                            });
                    })
                    ->get();
            }
            return view('admin.managemarketplaces', compact('marketplaces'));
        }
    }

    public function delete_market($id)
    {
        if (!Auth::check() or auth()->user()->ruolo != 'admin') {
            return redirect()->route('welcome');
        }
        $market = Marketplace::find($id);
        $market->delete();
        return redirect()->route('admin.market');
    }

    public function edit_market_libro($id)
    {
        if (!Auth::check() or auth()->user()->ruolo != 'admin') {
            return redirect()->route('welcome');
        }
        $marketplace = Marketplace::find($id);
        $dipartimenti = Department::all();
        $facolta = Course::all();
        return view('admin.editmarketlibro', compact('marketplace', 'dipartimenti', 'facolta'));
    }

    public function edit_market_appunti($id)
    {
        if (!Auth::check() or auth()->user()->ruolo != 'admin') {
            return redirect()->route('welcome');
        }
        $marketplace = Marketplace::find($id);
        $dipartimenti = Department::all();
        $facolta = Course::all();
        return view('admin.editmarketappunti', compact('marketplace', 'dipartimenti', 'facolta'));
    }

    public function update_market(Request $request, $id)
    {
        if (!Auth::check() or auth()->user()->ruolo != 'admin') {
            return redirect()->route('welcome');
        }

        $marketplace = Marketplace::find($id);

        $tipo = $request->input('tipo');

        if ($tipo == "appunti"){
            // se sono qui vuol dire che sto modificando un annuncio per gli appunti
            $request->validate([
                '_token' => 'required',
                'titolo' => 'required|string|max:255',
                'autore' => 'string|max:255',
                'department_id' => 'required|exists:departments,id',
                'course_id' => 'required|exists:courses,id',
                'corso' => 'numeric',
                'gratis' => 'boolean',
                'prezzo' => 'numeric',
                'descrizione' => 'string',
                'isbn' => 'string',
                'tipo' => 'string',
                'stato' => 'string',
                'lingua' => 'string',
                'file' => 'file|nullable|mimes:pdf,doc,docx,txt,xlsx,ods,csv,tsv|max:100000',
                'hidden' => 'boolean',
                'user_id' => 'required|exists:users,id'
            ]);

            $marketplace->titolo = $request->input('titolo');
            $marketplace->autore = $request->input('autore');
            $marketplace->department_id = $request->input('department_id');
            $marketplace->course_id = $request->input('course_id');
            $marketplace->corso = $request->input('corso');
            $marketplace->gratis = $request->input('gratis');
            $marketplace->prezzo = $request->input('prezzo');
            $marketplace->descrizione = $request->input('descrizione');
            $marketplace->isbn = $request->input('isbn');
            $marketplace->tipo = $request->input('tipo');
            $marketplace->stato = $request->input('stato');
            $marketplace->lingua = $request->input('lingua');
            $marketplace->hidden = $request->input('hidden');
            $marketplace->immagine = null;
            

            if ($request->hasFile('file')){
                // Elimina il vecchio file se esiste
                if ($marketplace->path_file) {
                    Storage::delete($marketplace->path_file);
                }
                // Salva il nuovo file
                $path = Storage::putFile('files', $request->file('file'));
                $marketplace->path_file = $path;
            }
        

            $marketplace->user_id = $request->input('user_id');
            $marketplace->save();
            return redirect()->route('admin.market');
        }else {
            // Se sono qui vuol dire che sto modificando un annuncio per un libro
            $request->validate([
                '_token' => 'required',
                'titolo' => 'required|string|max:255',
                'autore' => 'string|max:255',
                'department_id' => 'required|exists:departments,id',
                'course_id' => 'required|exists:courses,id',
                'corso' => 'numeric',
                'gratis' => 'boolean',
                'prezzo' => 'numeric',
                'descrizione' => 'string',
                'isbn' => 'string',
                'tipo' => 'string',
                'stato' => 'string',
                'lingua' => 'string',
                'immagine' => 'image|nullable|mimes:jpeg,png,jpg,gif,svg|max:4096',
                'hidden' => 'boolean',
                'user_id' => 'required|exists:users,id'
            ]);

            $marketplace->titolo = $request->input('titolo');
            $marketplace->autore = $request->input('autore');
            $marketplace->department_id = $request->input('department_id');
            $marketplace->course_id = $request->input('course_id');
            $marketplace->corso = $request->input('corso');
            $marketplace->gratis = $request->input('gratis');
            $marketplace->prezzo = $request->input('prezzo');
            $marketplace->descrizione = $request->input('descrizione');
            $marketplace->isbn = $request->input('isbn');
            $marketplace->tipo = $request->input('tipo');
            $marketplace->stato = $request->input('stato');
            $marketplace->lingua = $request->input('lingua');
            $marketplace->hidden = $request->input('hidden');
            
            // Salvataggio dell'immagine e rimozione di quella vecchia
            if ($request->hasFile('immagine')) {
                // Elimina il vecchio file se esiste
                if ($marketplace->immagine) {
                    File::delete($marketplace->immagine);
                }
                // Ottieni l'istanza del file
                $file = $request->file('immagine');
            
                // Genera un nome univoco per il file
                $fileName = uniqid() . '.' . $file->getClientOriginalExtension();
            
                // Sposta il file nella directory pubblica
                $filePath = $file->move(public_path('uploads'), $fileName);
            
                // Salva il percorso del file nel database
                $marketplace->immagine = 'uploads/' . $fileName;
            }

            $marketplace->path_file = null;
            $marketplace->user_id = $request->input('user_id');
            $marketplace->save();
            return redirect()->route('admin.market');
        }
    }







    // sezione bacheca
    public function board(Request $request)
    {
        if (!Auth::check() or auth()->user()->ruolo != 'admin') {
            return redirect()->route('welcome');
        }

        // se inserito il nome dell'utente che ha pubblicato il post o il titolo del post
        // ritorna solo quel post nella tabella
        if ($request->has('cerca')) {
            $posts = Board::where('title', 'like', '%' . $request->cerca . '%')
                ->orWhereHas('user', function ($query) use ($request) {
                    $query->where('name', 'like', '%' . $request->cerca . '%');
                })
                ->get();
            return view('admin.manageboard', compact('posts'));
        }


        // prendo i post con gli utenti così ho i dati dell'utente che ha scritto il post
        $posts = Board::with('user')->get();
        return view('admin.manageboard', compact('posts'));
    }

    public function delete_board($id)
    {
        if (!Auth::check() or auth()->user()->ruolo != 'admin') {
            return redirect()->route('welcome');
        }
        $post = Board::find($id);
        $post->delete();
        return redirect()->route('admin.board');
    }

    public function edit_board($id)
    {
        if (!Auth::check() or auth()->user()->ruolo != 'admin') {
            return redirect()->route('welcome');
        }
        $post = Board::find($id);
        return view('admin.editboard', compact('post'));
    }

    public function update_board(Request $request, $id)
    {
        if (!Auth::check() or auth()->user()->ruolo != 'admin') {
            return redirect()->route('welcome');
        }
        $post = Board::find($id);
        $post->update($request->all());
        return redirect()->route('admin.board');
    }

}