<?php

namespace app\controllers;

use app\models\UserModel;
use Flight;

class AuthController
{
    private static function startSession(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
    }

    public static function showLogin(): void
    {
        Flight::render('login', ['error' => null]);
    }

    public static function login(): void
    {
        self::startSession();

        $req = Flight::request()->data;
        $email = trim((string) ($req->email ?? ''));
        $password = (string) ($req->mot_de_passe ?? '');

        if ($email === '' || $password === '') {
            Flight::render('login', ['error' => 'Email et mot de passe requis.']);
            return;
        }

        $user = UserModel::findByEmail($email);

        if (!$user || !(int) $user['actif'] || !password_verify($password, $user['mot_de_passe_hash'])) {
            Flight::render('login', ['error' => 'Identifiants invalides.']);
            return;
        }

        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['role_id'] = (int) $user['role_id'];
        $_SESSION['nom'] = $user['nom'];

        Flight::redirect('/dashboard');
    }

    public static function logout(): void
    {
        self::startSession();
        session_unset();
        session_destroy();
        Flight::redirect('/login');
    }

    public static function showRegister(): void
    {
        Flight::render('register', ['error' => null]);
    }

    public static function register(): void
    {
        $req = Flight::request()->data;
        $nom = trim((string) ($req->nom ?? ''));
        $prenom = trim((string) ($req->prenom ?? ''));
        $email = trim((string) ($req->email ?? ''));
        $password = (string) ($req->mot_de_passe ?? '');

        if ($nom === '' || $prenom === '' || $email === '' || strlen($password) < 6) {
            Flight::render('register', ['error' => 'Champs invalides.']);
            return;
        }

        if (UserModel::findByEmail($email)) {
            Flight::render('register', ['error' => 'Email deja utilise.']);
            return;
        }

        UserModel::create([
            'role_id' => 2,
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email,
            'mot_de_passe' => $password,
        ]);

        Flight::redirect('/login');
    }

    public static function index(): void
    {
        Flight::render('users/index', ['users' => UserModel::getAll()]);
    }

    public static function store(): void
    {
        $req = Flight::request()->data;
        $nom = trim((string) ($req->nom ?? ''));
        $prenom = trim((string) ($req->prenom ?? ''));
        $email = trim((string) ($req->email ?? ''));
        $password = (string) ($req->mot_de_passe ?? '');

        if ($nom !== '' && $prenom !== '' && $email !== '' && strlen($password) >= 6 && !UserModel::findByEmail($email)) {
            UserModel::create([
                'role_id' => (int) ($req->role_id ?? 2),
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email,
                'mot_de_passe' => $password,
            ]);
        }

        Flight::redirect('/users');
    }

    public static function update(int $id): void
    {
        $req = Flight::request()->data;
        $nom = trim((string) ($req->nom ?? ''));
        $prenom = trim((string) ($req->prenom ?? ''));
        $email = trim((string) ($req->email ?? ''));

        if ($id > 0 && $nom !== '' && $prenom !== '' && $email !== '') {
            UserModel::update($id, [
                'role_id' => (int) ($req->role_id ?? 2),
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email,
                'mot_de_passe' => (string) ($req->mot_de_passe ?? ''),
                'actif' => (int) ($req->actif ?? 1),
            ]);
        }

        Flight::redirect('/users');
    }

    public static function destroy(int $id): void
    {
        if ($id > 0) {
            UserModel::delete($id);
        }

        Flight::redirect('/users');
    }
}