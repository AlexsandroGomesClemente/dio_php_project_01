<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello','HelloWorldController@sayHello');

Route::post('/hello-post', function () {
    return 'Hello via POST!';
});
