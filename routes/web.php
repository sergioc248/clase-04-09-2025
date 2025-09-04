<?php

use Illuminate\Support\Facades\Route;

Route::get('/contacto', function () {
    return view("formulario");
});

Route::get('/contacto/store', function () {
    print_r($_GET);
}) -> name('contacto.store');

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
    
    echo "************* FUNCIONES ************* <br><br>";
    echo printUser(age: $age, name: $name);
    
    printUserWithCallBack(age: $age, name: $name, callable: function(){
        echo "Esta es una funcion callback, saludos! <br>";
    });

    echo "************* LISTAS Y MAPAS ************* <br><br>";

    $lista = ["Fabian", "Suarez", 30, true];

    echo $lista[1];

    $listProduct = [
        "Camiseta" => [
            "name" => "Camisa",
            "price" => 20.5,
            "stock" => 100,
            "isActive" => true
        ],
        "Camiseta" => [
            "name" => "Camisa",
            "price" => 20.5,
            "stock" => 100,
            "isActive" => true
        ]
    ];
    
    echo $listProduct["Camiseta"]["stock"];

    echo "************* BUCLES ************* <br><br>";

    for ($i = 0; $i < count($lista); $i++) {
        echo $lista[$i] . "<br>";
    }
    
    foreach ($listProduct as $product) {
        echo $product["name"] . " - " . $product["price"] . "<br>";
        
    }
    return view('welcome');
});

function printUser(string $name, int $age){
    return "El nombre del usuario es $name y su edad es $age años <br>";
}

function printUserWithCallBack(string $name, int $age, callable $callable){
    return "Soy $name y tengo $age años <br>";
    $callable();
}