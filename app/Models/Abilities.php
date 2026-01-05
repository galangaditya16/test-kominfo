<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Abilities extends Model
{
    //

    protected $table = 'abilities';
    protected $fillable = ['name'];

    public function pokemon(){
        return $this->belongsTo(PokemonAbilities::class,'abilities_id');
    }
}
