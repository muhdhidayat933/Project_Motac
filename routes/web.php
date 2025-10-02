<?php

use Illuminate\Support\Facades\Route;
use Cloudstudio\Ollama\Facades\Ollama;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

//oute::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/ollama-test', function () {
    $response = Ollama::agent('You are a helpful assistant.')
        ->prompt('Say hello in a friendly way!')
        ->model('llama3.1') // make sure this model exists in your Ollama
        ->ask();

    return $response['response']; 
});
