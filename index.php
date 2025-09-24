<?php
session_start();
if (isset($_SESSION['user_id'])) { header('Location: dashboard.php'); exit; }
$msg = $_GET['msg'] ?? null; $ok = $_GET['ok'] ?? null;
?>
<!DOCTYPE html><html lang="pt-BR"><head>
<meta charset="UTF-8"><title>Login</title><link rel="stylesheet" href="style.css"></head><body>
<header><a class="logo" href="index.php">MinhaFlix</a><nav><a href="index.php">Login</a><a href="register.php">Registrar</a></nav></header>
<main><div class="card"><h1>Entrar</h1>
<?php if($msg): ?><div><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if($ok): ?><div><?= htmlspecialchars($ok) ?></div><?php endif; ?>
<form method="post" action="login_action.php">
<input type="email" name="email" placeholder="E-mail" required>
<input type="password" name="password" placeholder="Senha" required>
<button type="submit">Entrar</button></form>
</div></main></body></html>