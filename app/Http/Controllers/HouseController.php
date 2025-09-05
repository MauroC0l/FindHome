<?php

// Controller della pagina di inserimento case (primaria)

namespace App\Http\Controllers;

use App\Models\House;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\Housecarousel;

class HouseController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index(Request $request){

        // prendo le ultime 3 case create dal database
        $houses = House::orderBy('created_at', 'desc')->take(3)->get();
        return view('houses.index', compact('houses'));
    }

    public function ricerca(Request $request){

        // Controllo che il metodo sia post in modo da capire se sono stati inseriti dei dati dall'utente nel form
        if ($request->isMethod('post')) {
            // Recupera i valori dei filtri dal form
            $n_stanze_libere = $request->input('n_stanze_libere');
            $prezzo_min = $request->input('prezzo_min');
            $prezzo_max = $request->input('prezzo_max');
            $libera_da = $request->input('libera_da');
            $bagni = $request->input('n_bagni');
            $ascensore = $request->input('ascensore');
            $giardino = $request->input('giardino');
            $posto_auto = $request->input('posto_auto');
            $cantina = $request->input('cantina');
            $soffitta = $request->input('soffitta');
            $terrazzo = $request->input('terrazzo');
    
            // Eseguo dei controlli sui dati
            $rules = [
                'n_stanze_libere' => 'nullable|integer|min:1',
                'prezzo_min' => 'nullable|numeric|min:1',
                'prezzo_max' => 'nullable|numeric|min:1',
                'libera_da' => 'nullable|date|after_or_equal:today',
                'n_bagni' => 'nullable|integer|min:1',
                'ascensore' => 'nullable|boolean',
                'giardino' => 'nullable|boolean',
                'posto_auto' => 'nullable|boolean',
                'cantina' => 'nullable|boolean',
                'soffitta' => 'nullable|boolean',
                'terrazzo' => 'nullable|boolean',
            ];

            $validator = Validator::make($request->all(), $rules, [
                'n_stanze_libere.integer' => 'Il campo numero stanze libere deve essere un numero intero',
                'n_stanze_libere.min' => 'Il campo numero stanze libere deve essere maggiore di 0',
                'prezzo_min.numeric' => 'Il campo prezzo minimo deve essere un numero',
                'prezzo_min.min' => 'Il campo prezzo minimo deve essere maggiore di 0',
                'prezzo_max.numeric' => 'Il campo prezzo massimo deve essere un numero',
                'prezzo_max.min' => 'Il campo prezzo massimo deve essere maggiore di 0',
                'libera_da.date' => 'Il campo libera da deve essere una data',
                'n_bagni.integer' => 'Il campo numero bagni deve essere un numero intero',
                'n_bagni.min' => 'Il campo numero bagni deve essere maggiore o uguale a 1',
            ]);




            // Controllo che prezzo_min sia minore di prezzo_max altrimenti ritorno un errore
            $validator->sometimes('prezzo_min', 'max:'.$request->input('prezzo_max'), function ($input) {
                return $input->prezzo_min !== null && $input->prezzo_max !== null;
            });
        
            // faccio validazione degli input, altrimenti ritorno un errore
            $validator->validate();
    
    
            // Costruisci la query
            $query = House::query();
    
            // Applica i filtri solo se sono presenti nella richiesta
            if ($prezzo_min && $prezzo_max) {
                $query->where('prezzo', '>=', $prezzo_min) -> where('prezzo', '<=', $prezzo_max);
            }
            else if ($prezzo_min) {
                $query->where('prezzo', '>=', $prezzo_min);
            }
            else if($prezzo_max){
                $query->where('prezzo', '<=', $prezzo_max);
            }
            else {
                $query->where('prezzo', '>=', 0);
            }
            
            if ($n_stanze_libere) {
                $query->where('n_stanze_libere', '>=', $n_stanze_libere);
            }
    
            if ($libera_da) {
                $query->whereDate('libera_da', '>=', $libera_da);
            }
            
            if ($bagni) {
                $query->where('n_bagni', '>=', $bagni);
            }
    
            // Altri filtri
            if ($ascensore == 1) {
                $query->where('ascensore', '=', 1); 
            }
    
            if ($giardino == 1) {
                $query->where('giardino', '=', 1);
            }
    
    
            if ($posto_auto == 1) {
                $query->where('posto_auto', '=', 1);
    
            }
    
            if($cantina == 1) {
                $query->where('cantina', '=', 1);
            }
    
            if($soffitta == 1) {
                $query->where('soffitta', '=', 1);
            }
    
            if($terrazzo == 1) {
                $query->where('terrazzo', '=', 1);
            }
    


            // Esegui la query
            $houses = $query->orderBy('prezzo', 'asc')->get();
    
            // Recupero i dati inseriti precedentemente dall'utente alla prima ricerca
            $filters = $request->only(['n_stanze_libere', 'prezzo_min', 'prezzo_max', 'libera_da', 'n_bagni', 'ascensore', 'giardino', 'posto_auto', 'cantina', 'soffitta', 'terrazzo']);


            // Passa i risultati e i dati inseriti in precedenza alla vista
            return view('houses.ricerca', compact('houses', 'filters'));
        }

        // se il metodo non è post (non è una ricerca) vedo il form di ricerca con tutte le case disponibili
        $houses = House::all();
        return view('houses.ricerca', compact('houses'));
    }

    /** 
     *  Vista per la gestione delle proprie case
    */

    public function manage($id_proprietario)
    {
        if (auth()->user()->id != $id_proprietario) {
            return redirect('/houses');
        }

        $houses = House::where('user_id', $id_proprietario)->get(); //prendere tutte le case nella tabella con id_proprietario uguale a $id_proprietario
        return view('houses.manage', compact('houses')); //ritornare la vista index nella cartella houses con tutte le case del db
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if(!auth()->check()){
            return redirect()->route('login');
        }

        $cities = DB::table('cities')->get(); //prendere tutte le città dalla tabella cities
        return view('houses.create', compact('cities')); //ritornare la vista create nella cartella houses
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $input = $request->all(); //prendere tutti i dati inseriti nel form

        $validator = Validator::make($request->all(), [ //tutti i dati che prendi dal form controlla che siano dei tipi specifici
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:10000',
            'indirizzo' => 'required|string|max:255',
            'citta' => 'required|string|max:255',
            'descrizione' => 'string',
            'mq' => 'integer',
            'n_bagni' => 'integer',
            'n_stanze' => 'required|integer',
            'prezzo' => 'required|integer',

            'libera_da' => 'date',
            'n_stanze_libere' => 'integer',
            'posto_auto' => 'boolean',
            'giardino' => 'boolean',
            'cantina' => 'boolean',
            'soffitta' => 'boolean',
            'terrazzo' => 'boolean',
            'ascensore' => 'boolean',

            'user_id' => 'required|integer',     
        ], [
            'images.*.image' => 'Il file caricato deve essere un\'immagine',
            'images.*.mimes' => 'Il file caricato deve essere un\'immagine di tipo: jpeg, png, jpg, gif, svg',
            'images.*.max' => 'Il file caricato non deve superare i 10MB',
            'indirizzo.required' => 'Il campo indirizzo è obbligatorio',
            'citta.required' => 'Il campo città è obbligatorio',
            'n_stanze.required' => 'Il campo numero stanze è obbligatorio',
            'prezzo.required' => 'Il campo prezzo è obbligatorio',
            'descrizione.string' => 'Il campo descrizione deve essere una stringa',
            'mq.integer' => 'Il campo mq deve essere un numero intero',
            'n_bagni.integer' => 'Il campo numero bagni deve essere un numero intero',
            'n_stanze.integer' => 'Il campo numero stanze deve essere un numero intero',
            'prezzo.integer' => 'Il campo prezzo deve essere un numero intero',
            'libera_da.date' => 'Il campo libera da deve essere una data',
            'n_stanze_libere.integer' => 'Il campo numero stanze libere deve essere un numero intero',
        ] );

        if ($validator->fails()) {                  //se non sono del tipo specificato ritorna nella pagina di creazione
            return redirect('houses/create')
                        ->withErrors($validator)
                        ->withInput();
        }

        #Se n_stanze_libere è minore di n_stanze allora errore!
        if ($request->input('n_stanze_libere') > $request->input('n_stanze')) {
            return redirect('houses/create')
                        ->withErrors('Il numero di stanze libere non può essere maggiore del numero totale di stanze')
                        ->withInput();
        }

        # Se il prezzo è negativo allora errore!
        if ($request->input('prezzo') < 0) {
            return redirect('houses/create')
                        ->withErrors('Il prezzo non può essere negativo')
                        ->withInput();
        }
    
        $house = House::create($input);

        // creiamo le immagini della casa
        if ($request->hasFile('images')) {
            // se la casa è appena stata creata non ha immagini quindi la posizione è 0
            $pos = 1;
            foreach ($request->file('images') as $image) {
                $fileName = uniqid() . '.' . $image->getClientOriginalExtension();
                $filePath = $image->move(public_path('housesImages'), $fileName);
                $path = 'housesImages/' . $fileName;

                Housecarousel::create([
                    'house_id' => $house->id,
                    'img_path' => $path,
                    'position' => $pos,
                ]);
                // creata una nuova immagine la posizione aumenta di 1
                $pos++;
            }
        }


        return redirect('houses/manage/' . auth()->user()->id);
        

    }

    /**
     * Display the specified resource.
     */
    public function show(House $house)
    {
        return view('houses.show', compact('house')); //ritornare la vista show nella cartella houses con la casa selezionata
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(House $house)
    {

        if (!auth()->check()) {
            return redirect()->route('login');
        }else if(auth()->user()->id != $house->user_id){
            return redirect()->route('houses.index');
        }

        $cities = DB::table('cities')->get(); //prendere tutte le città dalla tabella cities

        // prendo tutte le immagini della casa
        $images = Housecarousel::where('house_id', $house->id)->orderBy('position', 'asc')->get();
        return view('houses.edit' , compact('house', 'cities', 'images')); //ritornare la vista edit nella cartella houses con la casa selezionata
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, House $house)
    {
        $input = $request->all(); //prendere tutti i dati inseriti nel form

        $validator = Validator::make($request->all(), [ //tutti i dati che prendi dal form controlla che siano dei tipi specifici
            'indirizzo' => 'required|string|max:255',
            'citta' => 'required|string|max:255',
            'descrizione' => 'string',
            'mq' => 'integer',
            'n_bagni' => 'integer',
            'n_stanze' => 'required|integer',
            'prezzo' => 'required|integer',

            'libera_da' => 'date',
            'n_stanze_libere' => 'integer',
            'posto_auto' => 'boolean',
            'giardino' => 'boolean',
            'cantina' => 'boolean',
            'soffitta' => 'boolean',
            'terrazzo' => 'boolean',
            'ascensore' => 'boolean',


            'user_id' => 'required|integer',
        ], [
            'indirizzo.required' => 'Il campo indirizzo è obbligatorio',
            'citta.required' => 'Il campo città è obbligatorio',
            'n_stanze.required' => 'Il campo numero stanze è obbligatorio',
            'prezzo.required' => 'Il campo prezzo è obbligatorio',
            'descrizione.string' => 'Il campo descrizione deve essere una stringa',
            'mq.integer' => 'Il campo mq deve essere un numero intero',
            'n_bagni.integer' => 'Il campo numero bagni deve essere un numero intero',
            'n_stanze.integer' => 'Il campo numero stanze deve essere un numero intero',
            'prezzo.integer' => 'Il campo prezzo deve essere un numero intero',
            'libera_da.date' => 'Il campo libera da deve essere una data',
            'n_stanze_libere.integer' => 'Il campo numero stanze libere deve essere un numero intero',
            
        ]);

        if ($validator->fails()) {                  //se non sono del tipo specificato ritorna nella pagina di creazione
            return redirect('houses/'. $house->id . '/edit')
                        ->withErrors($validator)
                        ->withInput();
        }

        if ($request->input('posto_auto') == 0) {
            $input['posto_auto'] = 0;
        }

        if ($request->input('giardino') == 0) {
            $input['giardino'] = 0;
        }

        if ($request->input('cantina') == 0) {
            $input['cantina'] = 0;
        }

        if ($request->input('soffitta') == 0) {
            $input['soffitta'] = 0;
        }

        if ($request->input('terrazzo') == 0) {
            $input['terrazzo'] = 0;
        }

        if ($request->input('ascensore') == 0) {
            $input['ascensore'] = 0;
        }

        #Se n_stanze_libere è minore di n_stanze allora errore!
        if ($request->input('n_stanze_libere') > $request->input('n_stanze')) {
            return redirect('houses/'. $house->id . '/edit')
                        ->withErrors('Il numero di stanze libere non può essere maggiore del numero totale di stanze')
                        ->withInput();
        }

        # Se il prezzo è negativo allora errore!
        if ($request->input('prezzo') < 0) {
            return redirect('houses/'. $house->id . '/edit')
                        ->withErrors('Il prezzo non può essere negativo')
                        ->withInput();
        }

        $house->update($input); // aggiorna la casa con i dati inseriti nel form
        return redirect('houses/manage/' . auth()->user()->id); //ritorna nella pagina index    
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(House $house)
    {
        if(!auth()->check()){
            return redirect()->route('login');
        }else if(auth()->user()->id != $house->user_id){
            return redirect()->route('houses.index');
        }

        $house->delete();
        $id_proprietario = auth()->user()->id;
        return redirect('/houses/manage/' . $id_proprietario);
    }


    /* Funzione per eliminare le immagini di una casa */
    public function deleteImage(Request $request)
    {
        $image = Housecarousel::find($request->input('id'));
        $house_id = $image->house_id;

        // prendo la posizione dell'immagine
        $pos = $image->position;

        // prendo tutte le immagini della casa
        $images = Housecarousel::where('house_id', $image->house_id)->orderBy('position', 'asc')->get();

        // elimino l'immagine
        $image->delete();

        // modifico la posizione delle immagini successive
        foreach ($images as $img) {
            if ($img->position > $pos) {
                $img->position = $img->position - 1;
                $img->save();
            }
        }

        return redirect('/houses/' . $house_id . '/edit');
    }


    /* Funzione per modificare la posizione di due immagini di una casa (SortableJS + AJAX) */
    public function changePosition(Request $request)
    {
        $image1 = Housecarousel::find($request->input('id1'));
        $image2 = Housecarousel::find($request->input('id2'));

        $pos1 = $image1->position;
        $pos2 = $image2->position;

        $image1->position = $pos2;
        $image2->position = $pos1;

        $image1->save();
        $image2->save();

        return redirect('/houses/' . $image1->house_id . '/edit');
    }

    /* Funzione per aggiungere foto alla casa dall'edit */
    public function uploadImages(Request $request)
    {
        $images = $request->file('images');
        $uploadedImages = [];

        // prendo la posizione dell'ultima immagine caricata nel database
        $lastImage = Housecarousel::where('house_id', $request->input('house_id'))->orderBy('position', 'desc')->first();
        // se non ci sono immagini la posizione è 1, se invece ci sono immagini la posizione è l'ultima posizione + 1
        $pos = $lastImage ? $lastImage->position + 1 : 1;

        foreach ($images as $image) {
            $fileName = uniqid() . '.' . $image->getClientOriginalExtension();
            $filePath = $image->move(public_path('housesImages'), $fileName);
            $path = 'housesImages/' . $fileName;

            $newImage = Housecarousel::create([
                'house_id' => $request->input('house_id'),
                'img_path' => $path,
                'position' => $pos,
            ]);

            $uploadedImages[] = $newImage;
            $pos++;
        }

        return response()->json(['images' => $uploadedImages]);
    }

}








