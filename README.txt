# Trabalho 4 — Exercício de Login em PHP (com placeholders)

Fluxo de autenticação com PHP + MySQL:

- Registro → register.php
- Login → index.php (POST para login_action.php)
- Painel → dashboard.php (protegido)
- Logout → logout.php

## Configuração
1) Crie um banco MySQL e rode o script schema.sql
2) Edite db.php e substitua [DB_HOST], [DB_NAME], [DB_USER], [DB_PASS]
3) Suba num servidor PHP e acesse index.php

Senhas: password_hash()
Conexão: PDO com prepared statements
