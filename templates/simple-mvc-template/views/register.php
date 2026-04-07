<?php
$pageTitle = 'Cadastro';
ob_start();
?>
<div class="card" style="max-width: 520px; margin: 48px auto;">
    <h1>Criar conta</h1>
    <p>Cadastre um usuario para testar o CRUD completo.</p>

    <form method="POST" action="index.php?route=register_action">
        <div class="field">
            <label for="name">Nome</label>
            <input type="text" id="name" name="name" required>
        </div>

        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
        </div>

        <div class="field">
            <label for="password">Senha</label>
            <input type="password" id="password" name="password" required>
        </div>

        <div class="field">
            <label for="password_confirmation">Confirmar senha</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required>
        </div>

        <button type="submit" class="button button-primary">Cadastrar</button>
    </form>

    <p style="margin-top: 16px;">
        Ja tem conta?
        <a href="index.php?route=login">Fazer login</a>
    </p>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
