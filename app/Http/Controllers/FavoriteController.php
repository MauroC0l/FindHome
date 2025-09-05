<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Marketplace;
use App\Models\User;
use App\Models\Favorite;

class FavoriteController extends Controller
{

    // preferiti del marketplace
    public function set_preferito(Request $request){
        $marketplace_id = $request->input('idItem');
        $user_id = $request->input('idUser');
        $marketplace = Marketplace::find($marketplace_id);
        $user = User::find($user_id);

        $nuovo_preferito = new Favorite();
        $nuovo_preferito->marketplace_id = $marketplace_id;
        $nuovo_preferito->user_id = $user_id;
        $nuovo_preferito->save();
    
        return response()->json(['preferito' => $nuovo_preferito]);
    }

    public function remove_preferito(Request $request){
        $marketplace_id = $request->input('idItem');
        $user_id = $request->input('idUser');
        $preferito = Favorite::where('marketplace_id', $marketplace_id)->where('user_id', $user_id)->first();
        $preferito->delete();
        return response()->json(['preferito' => $preferito]);
    }

}
