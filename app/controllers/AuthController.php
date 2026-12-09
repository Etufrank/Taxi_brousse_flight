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

    $user = UserModel::findByEmail($email);

    if (
        $email === '' ||
        $password === '' ||
        !$user ||
        !(int) $user['actif'] ||
        !password_verify($password, $user['mot_de_passe_hash'])
    ) {
        Flight::render('login', ['error' => 'Identifiants invalides.']);
        return;
    }

    session_regenerate_id(true);

    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['role_id'] = (int) $user['role_id'];
    $_SESSION['nom'] = $user['nom'];
    $_SESSION['prenom'] = $user['prenom'];
    $_SESSION['email'] = $user['email'];

    if ((int) $user['role_id'] === 1) {
        Flight::redirect('/admin/dashboard');
        return;
    }

    if ((int) $user['role_id'] === 2) {
        $pendingTripId = (int) ($_SESSION['trajet_en_attente'] ?? 0);
        if ($pendingTripId > 0) {
            unset($_SESSION['trajet_en_attente']);
            Flight::redirect('/reservation/' . $pendingTripId);
            return;
        }

        Flight::redirect('/clients/accueil');
        return;
    }

    Flight::render('login', ['error' => 'Rôle utilisateur non reconnu.']);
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
    public static function showForgotPassword(): void
    {
        self::startSession();
        Flight::render('forgot_password', [
            'error' => null,
            'resetLink' => null,
        ]);
    }

    public static function sendResetLink(): void
    {
        self::startSession();

        $email = trim((string) (Flight::request()->data->email ?? ''));
        if ($email === '') {
            Flight::render('forgot_password', [
                'error' => 'Veuillez entrer votre adresse email.',
                'resetLink' => null,
            ]);
            return;
        }

        $user = UserModel::findByEmail($email);
        if (!$user || !(int) $user['actif']) {
            Flight::render('forgot_password', [
                'error' => 'Aucun compte actif trouvé avec cet email.',
                'resetLink' => null,
            ]);
            return;
        }

        $token = bin2hex(random_bytes(16));
        $_SESSION['reset_token'] = $token;
        $_SESSION['reset_user_id'] = (int) $user['id'];
        $_SESSION['reset_expires'] = time() + 900; // Valide 15 minutes

        Flight::render('forgot_password', [
            'error' => null,
            'resetLink' => '/reset-password?token=' . $token,
        ]);
    }

    public static function showResetPassword(): void
    {
        self::startSession();

        $token = (string) (Flight::request()->query->token ?? '');
        $valid = isset($_SESSION['reset_token'], $_SESSION['reset_expires'])
            && hash_equals($_SESSION['reset_token'], $token)
            && time() <= (int) $_SESSION['reset_expires'];

        Flight::render('reset_password', [
            'error' => $valid ? null : 'Lien invalide ou expiré. Recommencez la demande.',
            'valid' => $valid,
            'token' => $token,
        ]);
    }

    public static function resetPassword(): void
    {
        self::startSession();

        $req = Flight::request()->data;
        $token = (string) ($req->token ?? '');
        $password = (string) ($req->mot_de_passe ?? '');
        $confirm = (string) ($req->confirmation ?? '');

        $valid = isset($_SESSION['reset_token'], $_SESSION['reset_user_id'], $_SESSION['reset_expires'])
            && hash_equals($_SESSION['reset_token'], $token)
            && time() <= (int) $_SESSION['reset_expires'];

        if (!$valid) {
            Flight::render('reset_password', [
                'error' => 'Session de réinitialisation expirée.',
                'valid' => false,
                'token' => '',
            ]);
            return;
        }

        if (strlen($password) < 6 || $password !== $confirm) {
            Flight::render('reset_password', [
                'error' => 'Mot de passe invalide (6 caractères min. et confirmation identique).',
                'valid' => true,
                'token' => $token,
            ]);
            return;
        }

        UserModel::updatePassword((int) $_SESSION['reset_user_id'], $password);

        unset($_SESSION['reset_token'], $_SESSION['reset_user_id'], $_SESSION['reset_expires']);
        Flight::redirect('/login');
    }
}
