<?php
$pageTitle = 'Login';
ob_start();
?>
<div class="card" style="max-width: 420px; margin: 48px auto;">
    <h1>Entrar</h1>
    <p>Use seu email e senha para acessar o CRUD de tarefas.</p>

    <form method="POST" action="index.php?route=login_action">
        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
        </div>

        <div class="field">
            <label for="password">Senha</label>
            <input type="password" id="password" name="password" required>
        </div>

        <button type="submit" class="button button-primary">Entrar</button>
    </form>

    <p style="margin-top: 16px;">
        Nao tem conta?
        <a href="index.php?route=register">Criar cadastro</a>
    </p>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
