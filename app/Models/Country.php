<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\State;
class Country extends Model
{
    protected $guarded = [];
    /** @use HasFactory<\Database\Factories\CountryFactory> */
    use HasFactory;

    public function state(){
        return $this->hasMany(State::class);
    }
}
