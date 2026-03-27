<?php

$a = 10;
$b = "10";

var_dump($a == $b); //true
var_dump($a === $b); //false

//inicializando a variável
// $nome === "Sergio";
// $idade = 30;

// $nome = "Maria";


// echo "Meu nome é " . $nome . " e tenho " . $idade . " anos.";

define("PI", 3.14);

echo "O valor de PI é: " . PI;

const EULER = 2.71828;
echo "O valor de Euler é: " . EULER;

//========================================

$idade = 25;

if ($idade < 18) {
    echo "Menor de idade";
} else {
    echo "Maior de idade";
 }

 $dia = 3;

switch ($dia) {
    case 1:
        echo "Segunda-feira";
         break;
     case 2:
        echo "Terça-feira";
         break;
    case 3:
         echo "Quarta-feira";
         break;
    case 4:
         echo "Quinta-feira";
         break;
     case 5:
         echo "Sexta-feira";

    default:
        echo "Dia inválido";
 }

$usuario = "admin";
$senha = "1234";



if ($usuario === "admin" && $senha === "123"){
    echo "Login realizado";
}else{
    echo "Usuario ou senha incorretos";
}