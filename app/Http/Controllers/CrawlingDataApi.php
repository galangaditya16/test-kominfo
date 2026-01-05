<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Abilities;
use App\Models\PokemonAbilities;
use App\Models\Pokemons;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
class CrawlingDataApi extends Controller
{
    //

    public function crawlin_data()
    {
        try {
            // DB::beginTransaction();
            for ($i = 1; $i <= 10; $i++) {
                $response = Http::get('https://pokeapi.co/api/v2/pokemon/'.$i.'/');
                if($response->successful()){
                    $pokemonData = $response->json();
                    $url = $pokemonData['sprites']['front_default'];
                    if($pokemonData['weight'] > 100 )
                    if($url){
                        $fileName = basename($url); // Mendapatkan nama file dari URL
                        $path = 'downloads/' . $fileName;
                        $fileContents = file_get_contents($url);
                        Storage::disk('public')->put($path, $fileContents);
                        $pathUrl = asset('storage/'.$path);
                        $pokemonDb = Pokemons::create([
                            'name' => $pokemonData['name'],
                            'base_experience' => $pokemonData['base_experience'],
                            'weight' => $pokemonData['weight'],
                            'path'   => $pathUrl
                        ]);
                        $abilities = $pokemonData['abilities'];
                        $abilitiesCount  = count($abilities);
                        if($abilitiesCount > 1){
                            foreach ( $abilities as $abilitie){
                                if(!$abilitie['is_hidden']){
                                    $ability = Abilities::create([
                                        'name' => $abilitie['ability']['name'],
                                    ]);
                                };
                            }
                        }
                        PokemonAbilities::create([
                            'pokemon_id' =>  $pokemonDb->id,
                            'abilities_id' => $ability->id
                        ]);
                    }
                }
            }


        } catch (\Throwable $th) {
            dd($th);
            return redirect()->back()->with('error','failed to fecth data');
        }
    }
}
