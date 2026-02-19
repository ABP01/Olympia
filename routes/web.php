<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $name = "BOGUE";
    return view('hello', compact('name'));
});
