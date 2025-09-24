<?php require __DIR__.'/auth.php'; ?>
<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8"><title>Painel</title><link rel="stylesheet" href="style.css"></head><body>
<header><a class="logo" href="dashboard.php">MinhaFlix</a><nav><a href="dashboard.php">Painel</a><a href="logout.php">Sair</a></nav></header>
<main><div class="card"><h1>Bem-vindo(a), <?= htmlspecialchars($_SESSION['user_name']) ?>!</h1></div></main></body></html>