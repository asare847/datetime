<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Student extends Model
{
    /** @use HasFactory<\Database\Factories\StudentFactory> */
    use HasFactory;

        protected $fillable = [
        
        'birth_date'
    ];

     public function setBirthDateAttribute($value) {
        $this->attributes['birth_date'] = Carbon::createFromFormat('d-m-Y',$value)->format('Y-m-d');
    }

}
