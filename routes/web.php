<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\DropdownController;

Route::get('/student/create','App\Http\Controllers\StudentController@create');
Route::post('/student/store','App\Http\Controllers\StudentController@store');
Route::get('/dropdown',[DropdownController::class,'index']);
Route::post('/api/fetch_state','App\Http\Controllers\DropdownController@fetchState');
Route::post('/api/fetch_cities','App\Http\Controllers\DropdownController@fetchCity');
Route::post('api/fetch-countries',[DropdownController::class,'fetchCountry']);


Route::get('/',function(){
    return view('pupil');
});