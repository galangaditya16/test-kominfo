<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PokemonAbilities extends Model
{
    //
    protected $table = 'pokemon_abilities';
    protected $fillable = ['pokemon_id','abilities_id'];


    public function pokemon(){
        return $this->hasMany(Pokemons::class, 'id','pokemon_id');
    }

    public function abilities() {
        return $this->hasMany(PokemonAbilities::class,'id','abilities_id');
    }
}
