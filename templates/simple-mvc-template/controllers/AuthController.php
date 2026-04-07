<?php

require_once __DIR__ . '/../models/User.php';

class AuthController
{
    public function login(string $email, string $password): bool
    {
        $email = strtolower(trim($email));
        $password = trim($password);

        if ($email === '' || $password === '') {
            setFlash('error', 'Preencha email e senha.');
            return false;
        }

        $user = User::findByEmail($email);

        if (!$user) {
            setFlash('error', 'Email ou senha invalidos.');
            return false;
        }

        $storedPassword = $user['password'];
        $isValid = password_verify($password, $storedPassword) || hash_equals((string) $storedPassword, $password);

        if (!$isValid) {
            setFlash('error', 'Email ou senha invalidos.');
            return false;
        }

        if (!password_get_info($storedPassword)['algo']) {
            User::updatePassword((int) $user['id'], password_hash($password, PASSWORD_DEFAULT));
        }

        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['user_name'] = $user['name'];

        return true;
    }

    public function register(string $name, string $email, string $password, string $passwordConfirmation): bool
    {
        $name = trim($name);
        $email = strtolower(trim($email));
        $password = trim($password);
        $passwordConfirmation = trim($passwordConfirmation);

        if ($name === '' || $email === '' || $password === '' || $passwordConfirmation === '') {
            setFlash('error', 'Preencha todos os campos.');
            return false;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            setFlash('error', 'Informe um email valido.');
            return false;
        }

        if ($password !== $passwordConfirmation) {
            setFlash('error', 'As senhas nao conferem.');
            return false;
        }

        if (strlen($password) < 6) {
            setFlash('error', 'A senha precisa ter pelo menos 6 caracteres.');
            return false;
        }

        if (User::findByEmail($email)) {
            setFlash('error', 'Ja existe um usuario com esse email.');
            return false;
        }

        $user = User::create($name, $email, $password);

        if (!$user) {
            setFlash('error', 'Nao foi possivel criar a conta.');
            return false;
        }

        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['user_name'] = $user['name'];

        return true;
    }

    public function logout(): void
    {
        $_SESSION = [];

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }
}
