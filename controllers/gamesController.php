<?php

require_once __DIR__ . '/../model/games.php';

class gamesController
{

    public function list()
    {

        if (!isset($_SESSION['user_id'])) {
            return [];
        }

        $user_id = $_SESSION['user_id'];

        $games = games::getAll();
        return $games;
    }
}
