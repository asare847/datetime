<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Country;
class State extends Model
{
    protected $guarded = [];
    /** @use HasFactory<\Database\Factories\StateFactory> */
    use HasFactory;

    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}
