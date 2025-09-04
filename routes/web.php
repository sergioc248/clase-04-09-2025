<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    echo "************* SERGIO CUADROS ************* <br><br>";
    $name = "Sergio Cuadros"; // string

    echo $name;
    $age = rand(18, 40); // int
    $height = 1.86; // float

    $isLogin = true; // bool

    echo "<br>";
    echo "Mi nombre es $name, tengo $age años y mido $height metros <br>";
    return view('welcome');
});
