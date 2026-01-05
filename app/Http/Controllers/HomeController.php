<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\PokemonAbilities;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    //

    public function index () {
        $pokemons = PokemonAbilities::with('abilities','pokemon')->get();
        return view('home.index',compact('pokemons'));
    }
}
