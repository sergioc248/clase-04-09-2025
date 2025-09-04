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
    
    echo "<br>";
    echo "************* ESTRUCTURAS DE CONTROL ************* <br><br>";
    echo "<br>";

    $message = "Hola soy $name";

    if($age > 18){
        $message .= ". Eres mayor de edad <br>";
    } else if ($age > 50) {
        $message .= ". Eres adulto mayor <br>";
    }
    else {
        $message .= ". Eres menor de edad <br>";
    }

    $message .= " ".($isLogin? "Ya estás logueado" : "No estás logueado")."<br>";
    echo $message;
    return view('welcome');
});
