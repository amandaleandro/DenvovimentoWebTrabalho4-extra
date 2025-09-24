<?php
require __DIR__.'/db.php'; session_start();
$email = filter_input(INPUT_POST,'email',FILTER_VALIDATE_EMAIL);
$pass = $_POST['password'] ?? '';
if(!$email || !$pass){ header('Location: index.php?msg=Credenciais inválidas'); exit; }
$stmt=$pdo->prepare('SELECT id,name,password_hash FROM users WHERE email=?');$stmt->execute([$email]);$u=$stmt->fetch();
if($u && password_verify($pass,$u['password_hash'])){$_SESSION['user_id']=$u['id'];$_SESSION['user_name']=$u['name'];header('Location: dashboard.php');exit;}
header('Location: index.php?msg=E-mail ou senha incorretos');