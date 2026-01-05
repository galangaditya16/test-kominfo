<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pokemons extends Model
{
    //
    protected $table = 'pokemons';
    protected $fillable = ['name','base_experience','weight','path'];

    public function ablilities(){
        return $this->belongsTo(PokemonAbilities::class,'pokemon_id');
    }
}
