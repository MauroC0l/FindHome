<?php

namespace App\Http\Controllers;

use App\Models\Marketplace;
use App\Models\User;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class PaymentController extends Controller
{
    // controller per la gestione dei pagamenti

    // funzione saldo: serve per fare il check dell'utente, se ha soldi a sufficienza o ono
    public function saldo(Request $request)
    {
        $user_id = $request->input('idUser');
        $user = User::find($user_id);
        return response()->json($user->portafoglio);
    }

    // funzione pagamento: serve per creare un pagamento nella tabella nel caso in cui un utente compri
    // qualcosa dal marketplace
    public function pagamento(Request $request)
    {
        $data = $request->all();
        $userId = $data['idUser'];
        $productId = $data['idItem'];

        $user = User::find($userId);
        $product = Marketplace::find($productId);

        if ($user->portafoglio < $product->prezzo) {
            $data['error'] = 'Credito insufficiente';
            return response()->json($data);
        } else {

            $user->portafoglio -= $product->prezzo;
            $user->save();

            $payment = new Payment();
            $payment->user_id = $userId;
            $payment->marketplace_id = $productId;
            $payment->is_paid = true;
            $payment->amount = $product->prezzo;
            $payment->payment_method = 'portafoglio';
            $payment->save();

            if ($product->tipo == 'libro') {
                // se il prodotto è un libro, lo segno come acquistato e lo nascondo dal marketplace
                // perchè non sarà più acquistabile 
                $product->hidden = true;
                $product->acquistato = true;
                $product->save();
            }
            $data['success'] = 'Pagamento effettuato con successo';
        }

        return response()->json($data);
    }
}
