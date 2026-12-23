<?php

use Illuminate\Support\Facades\Route;

Route::get("welcome", function () {
    return view("welcome");
});

Route::get("shop", function () {
    return view("shop");
});

Route::get("about", function () {
    return view("about");
});

Route::get("contcat", function () {
    return view("contcat");
});
