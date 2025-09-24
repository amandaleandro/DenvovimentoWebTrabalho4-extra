<?php
require __DIR__.'/db.php';
$name=trim($_POST['name']??'');$email=filter_input(INPUT_POST,'email',FILTER_VALIDATE_EMAIL);$pass=$_POST['password']??'';
if(!$name||!$email||strlen($pass)<6){header('Location: register.php?msg=Dados inválidos');exit;}
$check=$pdo->prepare('SELECT 1 FROM users WHERE email=?');$check->execute([$email]);if($check->fetch()){header('Location: register.php?msg=E-mail já cadastrado');exit;}
$hash=password_hash($pass,PASSWORD_DEFAULT);$ins=$pdo->prepare('INSERT INTO users(name,email,password_hash)VALUES(?,?,?)');$ins->execute([$name,$email,$hash]);
header('Location: index.php?ok=Cadastro realizado! Faça login');