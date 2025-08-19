<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Counter;
use App\Http\Controllers\DeControllerParaLiveWire;


Route::get('/', function () {
    return view('welcome')->with(['nome'=>'Gabriel']);
});

Route::get('/counter', Counter::class);//chama o render() automaticamente, como um inoker() do controller.