<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FindPlacesController extends Controller
{
    
    public function index()
    {
        return view('findplaces.index');
    }


}
