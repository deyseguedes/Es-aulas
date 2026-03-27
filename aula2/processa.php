<?php



$email = $_POST['email']; //o meu post recebe o name do html
$sobrenome = $_POST['sobrenome'];

if(empty($_POST['email']) || empty($_POST['sobrenome'])){
    echo "Preecha todos os dados";
}

echo "Email:" . $email;
echo "<br>";

echo "Sobrenome: $sobrenome";