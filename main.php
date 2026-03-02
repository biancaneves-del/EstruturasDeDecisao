<?php
$usuario = readline("Digite seu usuário: ");
$senha = readline("Digite sua senha: ");
$idade = readline("Digite sua idade: ");

if($usuario == "admin" && $senha == 1234){
  echo "Bem-vindo $usuario!";
}else if($usuario != "admin"){
  echo "O uruário está incorreto!";
}else if($senha != "1234"){
  echo "Sua senha está incorreta!";
}else{
  echo "O usuário e a senha estão incorretos!";
}

switch ($idade){
  case 18: 
    echo "Maior de idade!\n";
    break;
  case 17:
    echo "Menor de idade!\n";
    break;
  default: 
  echo "Não consegui classificar sua idade\n";
    break;
}