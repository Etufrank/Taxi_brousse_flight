<?php

namespace app\controllers;

use Flight;

class ClientController
{
    public static function accueil(): void
    {
        Flight::render('clients/accueil');
    }
}