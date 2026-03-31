<?php
require_once __DIR__ . '/../model/user.php';

class loginController
{
    public function login($email, $password)
    {
        $email = trim($email);
        $password = trim($password);

        $users = user::getAll();

        foreach ($users as $u) {

            if ($u['email'] === $email) {

                if (password_verify($password, $u['password'])) {
                    $this->createSession($u);
                    return true;
                }

                if ($u['password'] === $password) {
                    $this->createSession($u);
                    return true;
                }
            }
        }

        return false;
    }

    private function createSession($user)
    {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
    }
}