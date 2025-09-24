<?php
session_start();
if (isset($_SESSION['user_id'])) { header('Location: dashboard.php'); exit; }
$msg = $_GET['msg'] ?? null;
?>
<!DOCTYPE html><html lang="pt-BR"><head>
<meta charset="UTF-8"><title>Registrar</title><link rel="stylesheet" href="style.css"></head><body>
<header><a class="logo" href="index.php">MinhaFlix</a><nav><a href="index.php">Login</a><a href="register.php">Registrar</a></nav></header>
<main><div class="card"><h1>Criar conta</h1>
<?php if($msg): ?><div><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<form method="post" action="register_action.php">
<input type="text" name="name" placeholder="Nome" required>
<input type="email" name="email" placeholder="E-mail" required>
<input type="password" name="password" placeholder="Senha" required minlength="6">
<button type="submit">Registrar</button></form></div></main></body></html>