<?php

namespace App\Http\Controllers;

use App\Models\Marketplace;
use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\User;
use App\Models\Download;
use App\Models\Course;
use App\Models\Favorite;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class MarketplaceController extends Controller
{

    // all'interno del marketplace ci può entrare solo chi ha effettuato il login e ha il ruolo studente o admin

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // controllo se l'utente ha effettuato il login e se è uno studente o un admin
        if (!auth()->check()) {
            return redirect()->route('login');
        } else {
            if (auth()->user()->ruolo == 'studente' || auth()->user()->ruolo == 'admin') {
                $facolta = Course::all();
                return view('marketplace.index', compact('facolta'));
            } else {
                return redirect()->route('welcome');
            }
        }
    }

    public function ricerca(Request $request)
    {   
        // controllo se l'ultente ha effettuato il login
        if (!auth()->check()) {
            return redirect()->route('login');
        }else{
            if (auth()->user()->ruolo == 'studente' || auth()->user()->ruolo == 'admin') {
                $user_id = auth()->user()->id;
            } else {
                return redirect()->route('welcome');
            }
        }

        // recupero tutti gli oggetti comprati da un utente
        // prendo l'id dell'utente, tutti gli oggetti del marketplace e tutti i pagamenti confermati dell'utente
        $marketplaces = Marketplace::all();
        $user_id = auth()->user()->id;
        $payments = Payment::where('user_id', $user_id)->where('is_paid', 1)->get();

        // creo un array vuoto
        $oggetti_comprati = array();

        // per ogni pagamento confermato dell'utente
        foreach ($payments as $payment) {
            // per ogni oggetto del marketplace
            foreach ($marketplaces as $marketplace) {
                // se l'id dell'oggetto del marketplace è uguale all'id dell'oggetto comprato
                if ($marketplace->id == $payment->marketplace_id) {
                    // aggiungo l'oggetto comprato all'array
                    array_push($oggetti_comprati, $marketplace);
                }
            }
        }

        // recupero i preferiti di un utente
        $preferiti = Favorite::where('user_id', $user_id)->get();

        $oggetti_preferiti = array();

        foreach ($preferiti as $preferito) {
            foreach ($marketplaces as $marketplace) {
                if ($marketplace->id == $preferito->marketplace_id) {
                    array_push($oggetti_preferiti, $marketplace);
                }
            }
        }

        // se avviene una ricerca
        if ($request->isMethod('post')) {

            $facoltas = Course::all();

            // il validatore, dato che comunque è una ricerca ampia, non ha senso metterlo
            $nome = $request->input('ricerca');
            $facolta = $request->input('facolta');

            // se $facolta è vuoto allora prendo tutti i dati del marketplace che contengono la stringa inserita dall'utente
            if ($facolta == null) {
                $marketplaces = Marketplace::where('titolo', 'like', '%' . $nome . '%')->get();
            } else {
                // prendo tutti i dati del marketplace che contengono la stringa inserita dall'utente
                // e che appartengono alla facoltà selezionata
                $marketplaces = Marketplace::where('titolo', 'like', '%' . $nome . '%')
                ->where('course_id', $facolta)
                ->get();
            }


            // se non ci sono risultati ritorna una stringa con scritto "Nessun risultato trovato.."
            if ($marketplaces->isEmpty()) {
                return view('marketplace.ricerca', ['marketplaces' => $marketplaces, 'facoltas' => $facoltas  ,'filters' => $request->all()])->withErrors('Nessun risultato trovato.. cerca qualcos\'altro!');
            }
            

            // recupero i dati inseriti dall'utente
            $filters = $request->all();

            // ritorno la vista con i risultati della ricerca, i filtri e gli oggetti comprati
            return view('marketplace.ricerca', compact('marketplaces', 'filters', 'oggetti_comprati', 'oggetti_preferiti', 'facoltas'));
        }

        // se non è una ricerca allora ritorno tutta la tabella
        $facoltas = Course::all();
        $marketplaces = Marketplace::all();
        return view('marketplace.ricerca', ['marketplaces' => $marketplaces, 'oggetti_comprati' => $oggetti_comprati, 'oggetti_preferiti' => $oggetti_preferiti, 'facoltas' => $facoltas]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create_appunti()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        } else {
            if (auth()->user()->ruolo == 'studente' || auth()->user()->ruolo == 'admin') {
                $dipartimenti = DB::table('departments')->get();
                $facolta = DB::table('courses')->get();
                return view('marketplace.create_appunti', compact('dipartimenti', 'facolta'));
            } else {
                return redirect()->route('welcome');
            }
        }
    }

    public function create_libro()
    {

        if (!auth()->check()) {
            return redirect()->route('login');
        } else {
            if (auth()->user()->ruolo == 'studente' || auth()->user()->ruolo == 'admin') {
                $dipartimenti = DB::table('departments')->get();
                $facolta = DB::table('courses')->get();
                return view('marketplace.create_libro', compact('dipartimenti', 'facolta'));
            } else {
                return redirect()->route('welcome');
            }
        }        
    }

    /*
     *  Vista per gestire i propri annunci/file caricati 
     */
    public function manage($user_id)
    {

        if (!auth()->check()) {
            return redirect()->route('login');
        } else {
            if (auth()->user()->ruolo == 'studente' || auth()->user()->ruolo == 'admin') {
                // controllo se l'utente cerca di accedere alla propria pagina o no
                if (auth()->user()->id != $user_id) {
                    return redirect()->route('marketplace.index');
                }else {
                    $marketplaces = Marketplace::where('user_id', $user_id)->get();
                    $oggetti_comprati = Payment::where('user_id', $user_id)->where('is_paid', 1)->get();

                    if ($oggetti_comprati->isEmpty()) {
                        $oggetti_comprati = null;
                    }

                    $oggetti_scaricati = Download::where('user_id', $user_id)->get();

                    if ($oggetti_scaricati->isEmpty()) {
                        $oggetti_scaricati = null;
                    }

                    $oggetti_preferiti = Favorite::where('user_id', $user_id)->get();

                    if ($oggetti_preferiti->isEmpty()) {
                        $oggetti_preferiti = null;
                    }

                    return view('marketplace.manage', compact('marketplaces', 'oggetti_comprati', 'oggetti_scaricati', 'oggetti_preferiti'));
    
                } 
            } else {
                return redirect()->route('welcome');
            }
        }  

        }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $tipo = $request->input('tipo');

        if ($tipo == "appunti"){
            // se sono qui vuol dire che sto creando un annuncio per gli appunti

            $messages = [
                'titolo.required' => 'Il titolo è obbligatorio.',
                'titolo.string' => 'Il titolo deve essere una stringa.',
                'titolo.max' => 'Il titolo non può superare i 255 caratteri.',
                'autore.string' => "L'autore deve essere una stringa.",
                'autore.max' => "L'autore non può superare i 255 caratteri.",
                'department_id.required' => 'Il dipartimento è obbligatorio.',
                'department_id.exists' => 'Il dipartimento selezionato non esiste.',
                'course_id.required' => 'Il corso è obbligatorio.',
                'course_id.exists' => 'Il corso selezionato non esiste.',
                'corso.numeric' => 'Il corso deve essere un numero.',
                'gratis.boolean' => 'Il campo gratis deve essere vero o falso.',
                'prezzo.numeric' => 'Il prezzo deve essere un numero.',
                'descrizione.string' => 'La descrizione deve essere una stringa.',
                'isbn.string' => "L'ISBN deve essere una stringa.",
                'tipo.string' => 'Il tipo deve essere una stringa.',
                'stato.string' => 'Lo stato deve essere una stringa.',
                'lingua.string' => 'La lingua deve essere una stringa.',
                'file.file' => 'Il file deve essere un file.',
                'file.required' => 'Il file è obbligatorio.',
                'file.mimes' => 'Il file deve essere di uno dei seguenti tipi: pdf, doc, docx, txt, xlsx, ods, csv, tsv.',
                'file.max' => 'Il file non può superare i 100000 kilobytes.',
            ];


            $request->validate([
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
                'file' => 'file|required|mimes:pdf,doc,docx,txt,xlsx,ods,csv,tsv|max:100000',
                'hidden' => 'boolean',
                'user_id' => 'required|exists:users,id'
            ], $messages);


            
            
            $marketplace = new Marketplace();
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
            
            
            $path = Storage::putFile('files', $request->file('file'));
            $marketplace->path_file = $path;    // Salva il percorso del file nel database

            $marketplace->user_id = $request->input('user_id');
            $marketplace->save();

            return redirect()->route('marketplace.manage', $request->input('user_id'));
        }else {
            $messages = [
                'titolo.required' => 'Il titolo è obbligatorio.',
                'titolo.string' => 'Il titolo deve essere una stringa.',
                'titolo.max' => 'Il titolo non può superare i 255 caratteri.',
                'autore.string' => "L'autore deve essere una stringa.",
                'autore.max' => "L'autore non può superare i 255 caratteri.",
                'department_id.required' => 'Il dipartimento è obbligatorio.',
                'department_id.exists' => 'Il dipartimento selezionato non esiste.',
                'course_id.required' => 'Il corso è obbligatorio.',
                'course_id.exists' => 'Il corso selezionato non esiste.',
                'corso.numeric' => 'Il corso deve essere un numero.',
                'gratis.boolean' => 'Il campo gratis deve essere vero o falso.',
                'prezzo.numeric' => 'Il prezzo deve essere un numero.',
                'descrizione.string' => 'La descrizione deve essere una stringa.',
                'isbn.string' => "L'ISBN deve essere una stringa.",
                'tipo.string' => 'Il tipo deve essere una stringa.',
                'stato.string' => 'Lo stato deve essere una stringa.',
                'lingua.string' => 'La lingua deve essere una stringa.',
                'immagine.image' => "L'immagine deve essere un file di tipo immagine.",
                'immagine.required' => "L'immagine è obbligatoria.",
                'immagine.mimes' => "L'immagine deve essere di uno dei seguenti tipi: jpeg, png, jpg, gif, svg.",
                'immagine.max' => "L'immagine non può superare i 4096 kilobytes.",
                'hidden.boolean' => 'Il campo nascosto deve essere vero o falso.',
                'user_id.required' => "L'ID utente è obbligatorio.",
                'user_id.exists' => "L'utente selezionato non esiste.",
            ];

            // Se sono qui vuol dire che sto facendo un annuncio per un libro
            $request->validate([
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
                'immagine' => 'image|required|mimes:jpeg,png,jpg,gif,svg|max:4096',
                'hidden' => 'boolean',
                'user_id' => 'required|exists:users,id'
            ],  $messages);

            $marketplace = new Marketplace();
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
            
            // Salvataggio dell'immagine
            if ($request->hasFile('immagine')) {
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
            return redirect()->route('marketplace.manage', $request->input('user_id'));

        }
    }



    /**
     * Funzione per scaricare i file
     */
    public function download($id) 
    {

        $download = Download::where('marketplace_id', $id)->where('user_id', auth()->user()->id)->first();

        // se non c'è ancora stato un download da parte dell'utente, lo inserisco
        if($download == null){
            $download = new Download();
            $download->marketplace_id = $id;
            $download->user_id = auth()->user()->id;
            $download->save();

            // incremento il numero di download dell'oggetto
            $marketplace = Marketplace::findOrFail($id);
            $marketplace->increment('download');

            // Ottieni l'oggetto dal database
            $marketplace = Marketplace::findOrFail($id);

            // Ottieni il percorso del file
            $filePath = $marketplace->path_file;

            // Controlla se il file esiste
            if (Storage::exists($filePath)) {
                // Prendi il titolo dal database
                $fileName = $marketplace->titolo;

                // Genera un nome per il file da scaricare
                $downloadFileName = $fileName . '.' . pathinfo($filePath, PATHINFO_EXTENSION);

                // Ottieni il contenuto del file
                $fileContent = Storage::get($filePath);

                // Determina il tipo di contenuto in base all'estensione del file
                $contentType = mime_content_type(storage_path('app/'.$filePath));

                // Restituisci il file come download con il nome specificato
                return response($fileContent)
                    ->header('Content-Type', $contentType)
                    ->header('Content-Disposition', 'attachment; filename="'.$downloadFileName.'"');
            } else {
                // Se il file non esiste, ritorna un errore 404
                abort(404);
            }

        } else {
            // c'è già un download

            // Ottieni l'oggetto dal database
            $marketplace = Marketplace::findOrFail($id);

            // Ottieni il percorso del file
            $filePath = $marketplace->path_file;

            // Controlla se il file esiste
            if (Storage::exists($filePath)) {
                // Prendi il titolo dal database
                $fileName = $marketplace->titolo;

                // Genera un nome per il file da scaricare
                $downloadFileName = $fileName . '.' . pathinfo($filePath, PATHINFO_EXTENSION);

                // Ottieni il contenuto del file
                $fileContent = Storage::get($filePath);

                // Determina il tipo di contenuto in base all'estensione del file
                $contentType = mime_content_type(storage_path('app/'.$filePath));

                // Restituisci il file come download con il nome specificato
                return response($fileContent)
                    ->header('Content-Type', $contentType)
                    ->header('Content-Disposition', 'attachment; filename="'.$downloadFileName.'"');
            } else {
                // Se il file non esiste, ritorna un errore 404
                abort(404);
            }
        }
    }

    /**
     * Display the specified resource.
     */
    public function show_appunti(Marketplace $marketplace)
    {

        if (!auth()->check()) {
            return redirect()->route('login');
        } else {
            if (auth()->user()->ruolo == 'studente' || auth()->user()->ruolo == 'admin') {
                // prendo tutti gli oggetti comprati dalla persona
                $oggetti_comprati = Payment::where('user_id', auth()->user()->id)->where('is_paid', 1)->get();

                // prendo tutti gli oggetti caricati dall'utente
                $marketplaces = Marketplace::where('user_id', auth()->user()->id)->get();

                // se negli oggetti caricati compare anche l'oggetto che sto vedendo,
                // creo una variabile a True
                $caricato = false;
                foreach ($marketplaces as $market) {
                    if ($market->id == $marketplace->id) {
                        $caricato = true;
                    }
                }

                // se negli oggetti comprati compare anche l'oggetto che sto vedendo, 
                // creo una variabile a True
                $comprato = false;
                foreach ($oggetti_comprati as $oggetto) {
                    if ($oggetto->marketplace_id == $marketplace->id) {
                        $comprato = true;
                    }
                }

                return view('marketplace.show_appunti', compact('marketplace', 'comprato', 'caricato'));
            } else {
                return redirect()->route('welcome');
            }
        }
    }

    public function show_libro(Marketplace $marketplace)
    {

        if (!auth()->check()) {
            return redirect()->route('login');
        } else {
            if (auth()->user()->ruolo == 'studente' || auth()->user()->ruolo == 'admin') {
                // prendo tutti gli oggetti caricati dall'utente
                $marketplaces = Marketplace::where('user_id', auth()->user()->id)->get();
                
                $caricato = false;
                foreach ($marketplaces as $market) {
                    if ($market->id == $marketplace->id) {
                        $caricato = true;
                    }
                }

                return view('marketplace.show_libro', compact('marketplace', 'caricato'));
            } else {
                return redirect()->route('welcome');
            }
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit_libri(Marketplace $marketplace)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        } else {
            if (auth()->user()->ruolo == 'studente' || auth()->user()->ruolo == 'admin') {
                $dipartimenti = DB::table('departments')->get();
                $facolta = DB::table('courses')->get();
                return view('marketplace.edit_libro', compact('marketplace', 'dipartimenti', 'facolta'));
            } else {
                return redirect()->route('welcome');
            }
        }        
    }

    public function edit_appunti(Marketplace $marketplace)
    {

        if (!auth()->check()) {
            return redirect()->route('login');
        } else {
            if (auth()->user()->ruolo == 'studente' || auth()->user()->ruolo == 'admin') {
                $dipartimenti = DB::table('departments')->get();
                $facolta = DB::table('courses')->get();
                return view('marketplace.edit_appunti', compact('marketplace', 'dipartimenti', 'facolta'));
            } else {
                return redirect()->route('welcome');
            }
        }          
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Marketplace $marketplace)
    {
        $tipo = $request->input('tipo');

        if ($tipo == "appunti"){
            $messages = [
                'titolo.required' => 'Il titolo è obbligatorio.',
                'titolo.string' => 'Il titolo deve essere una stringa.',
                'titolo.max' => 'Il titolo non può superare i 255 caratteri.',
                'autore.string' => "L'autore deve essere una stringa.",
                'autore.max' => "L'autore non può superare i 255 caratteri.",
                'department_id.required' => 'Il dipartimento è obbligatorio.',
                'department_id.exists' => 'Il dipartimento selezionato non esiste.',
                'course_id.required' => 'Il corso è obbligatorio.',
                'course_id.exists' => 'Il corso selezionato non esiste.',
                'corso.numeric' => 'Il corso deve essere un numero.',
                'gratis.boolean' => 'Il campo gratis deve essere vero o falso.',
                'prezzo.numeric' => 'Il prezzo deve essere un numero.',
                'descrizione.string' => 'La descrizione deve essere una stringa.',
                'isbn.string' => "L'ISBN deve essere una stringa.",
                'tipo.string' => 'Il tipo deve essere una stringa.',
                'stato.string' => 'Lo stato deve essere una stringa.',
                'lingua.string' => 'La lingua deve essere una stringa.',
                'file.file' => 'Il file deve essere un file.',
                'file.required' => 'Il file è obbligatorio.',
                'file.mimes' => 'Il file deve essere di uno dei seguenti tipi: pdf, doc, docx, txt, xlsx, ods, csv, tsv.',
                'file.max' => 'Il file non può superare i 100000 kilobytes.',
            ];

            // se sono qui vuol dire che sto modificando un annuncio per gli appunti
            $request->validate([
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
            ], $messages);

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

            return redirect()->route('marketplace.manage', $request->input('user_id'));
        }else {
            $messages = [
                'titolo.required' => 'Il titolo è obbligatorio.',
                'titolo.string' => 'Il titolo deve essere una stringa.',
                'titolo.max' => 'Il titolo non può superare i 255 caratteri.',
                'autore.string' => "L'autore deve essere una stringa.",
                'autore.max' => "L'autore non può superare i 255 caratteri.",
                'department_id.required' => 'Il dipartimento è obbligatorio.',
                'department_id.exists' => 'Il dipartimento selezionato non esiste.',
                'course_id.required' => 'Il corso è obbligatorio.',
                'course_id.exists' => 'Il corso selezionato non esiste.',
                'corso.numeric' => 'Il corso deve essere un numero.',
                'gratis.boolean' => 'Il campo gratis deve essere vero o falso.',
                'prezzo.numeric' => 'Il prezzo deve essere un numero.',
                'descrizione.string' => 'La descrizione deve essere una stringa.',
                'isbn.string' => "L'ISBN deve essere una stringa.",
                'tipo.string' => 'Il tipo deve essere una stringa.',
                'stato.string' => 'Lo stato deve essere una stringa.',
                'lingua.string' => 'La lingua deve essere una stringa.',
                'immagine.image' => "L'immagine deve essere un file di tipo immagine.",
                'immagine.required' => "L'immagine è obbligatoria.",
                'immagine.mimes' => "L'immagine deve essere di uno dei seguenti tipi: jpeg, png, jpg, gif, svg.",
                'immagine.max' => "L'immagine non può superare i 4096 kilobytes.",
                'hidden.boolean' => 'Il campo nascosto deve essere vero o falso.',
                'user_id.required' => "L'ID utente è obbligatorio.",
                'user_id.exists' => "L'utente selezionato non esiste.",
            ];

            // Se sono qui vuol dire che sto modificando un annuncio per un libro
            $request->validate([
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
            ], $messages);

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
            return redirect()->route('marketplace.manage', $request->input('user_id'));
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Marketplace $marketplace)
    {
        $id_utente = $marketplace->user_id;
        $marketplace->delete();
        return redirect()->route('marketplace.manage', $id_utente);
    }
}
