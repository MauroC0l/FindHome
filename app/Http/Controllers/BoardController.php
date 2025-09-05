<?php

namespace App\Http\Controllers;

use App\Models\Board;
use Illuminate\Http\Request;

class BoardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $annunci = Board::all();

        // se l'utente è loggato, faccio il check per vedere se ha almeno un annuncio pubblicato
        if (auth()->check()) {
            $user_id = auth()->user()->id;
            $annunci_utente = Board::where('user_id', $user_id)->get();
            if (count($annunci_utente) > 0) {
                $has_annunci = true;
            } else {
                $has_annunci = false;
            }
        }else{
            $has_annunci = false;
        }
        return view('board.index', compact('annunci', 'has_annunci'));
    }

    /* Funzione per chiamata AJAX che ritorna solo gli annunci dell'utente */
    public function getMyPosts(Request $request)
    {
        // prendo idUtente dai data della chiamata ajax
        $user_id = $request->input('idUtente');
        $annunci = Board::where('user_id', $user_id)->get();
        return response()->json($annunci);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if(!auth()->check()){
            return redirect()->route('login');
        }
        return view('board.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
            'user_id' => 'required|exists:users,id'
        ]);

        $title = $request->input('title');
        $content = $request->input('content');

        // se content sono più di 500 caratteri
        // ritorna con un errore
        if (strlen($content) > 500) {
            return response()->json(['status' => 'error', 'error' => 'Il contenuto non può superare i 500 caratteri']);
        }

        $user_id = $request->input('user_id');

        $board = new Board();
        $board->title = $title;
        $board->content = $content;
        $board->user_id = $user_id;
        $board->save();

        // ritorno alla chiamata ajax con un messaggio di successo
        return response()->json(['status' => 'success', 'success' => 'Annuncio creato con successo']);
    }

    /**
     * Display the specified resource.
     */
    public function show(Board $board)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Board $board)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }else if(auth()->user()->id != $board->user_id){
            return redirect()->route('board.index');
        }
        return view('board.edit', compact('board'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Board $board)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
            'user_id' => 'required|exists:users,id'
        ]);

        $title = $request->input('title');
        $content = $request->input('content');

        // se content sono più di 500 caratteri
        // ritorna con un errore
        if (strlen($content) > 500) {
            return response()->json(['status' => 'error', 'error' => 'Il contenuto non può superare i 500 caratteri']);
        }

        $user_id = $request->input('user_id');

        $board->title = $title;
        $board->content = $content;
        $board->user_id = $user_id;
        $board->save();

        // ritorno alla chiamata ajax con un messaggio di successo
        return response()->json(['status' => 'success', 'success' => 'Annuncio modificato con successo']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        $id = $request->input('id');
        $board = Board::find($id);
        $board->delete();

        return response()->json(['status' => 'success', 'success' => 'Annuncio eliminato con successo']);
    }

    /**
     * Funzione che cancella un annuncio dalla bacheca dopo 30 giorni
     * (funzione che potrebbe essere chiamata da un cronjob, ma per simulare il funzionamento)
     * (verrà chiamata da un pulsante nell'admin panel)
     */
    public function deleteOldAnnunci()
    {
        $annunci = Board::all();
        foreach ($annunci as $annuncio) {
            $data_creazione = $annuncio->created_at;
            $data_corrente = date('Y-m-d H:i:s');
            $differenza = strtotime($data_corrente) - strtotime($data_creazione);
            // 86400 è il numero di secondi in un giorno, facendo così converto la differenza in giorni
            $differenza_giorni = $differenza / 86400;
            if ($differenza_giorni > 30) {
                $annuncio->delete();
            }
        }

        return response()->json(['status' => 'success', 'success' => 'Annunci più vecchi di 30 giorni eliminati con successo']);
    }
}
