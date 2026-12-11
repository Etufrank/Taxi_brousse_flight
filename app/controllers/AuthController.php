<?php

namespace app\controllers;

use app\helpers\helper;
use app\models\UserModel;
use Flight;

class AuthController
{
    private const ROLE_ADMIN = 1;
    private const ROLE_USER = 2;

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
        $email = strtolower(trim((string) ($req->email ?? '')));
        $password = (string) ($req->mot_de_passe ?? '');

        $user = UserModel::findByEmail($email);

        if (
            $email === '' ||
            $password === '' ||
            !$user ||
            !(int) $user['actif'] ||
            !password_verify($password, (string) $user['mot_de_passe_hash'])
        ) {
            Flight::render('login', ['error' => 'Identifiants invalides.']);
            return;
        }

        session_regenerate_id(true);

        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['role_id'] = (int) $user['role_id'];
        $_SESSION['nom'] = (string) $user['nom'];
        $_SESSION['prenom'] = (string) $user['prenom'];
        $_SESSION['email'] = (string) $user['email'];

        if ((int) $user['role_id'] === self::ROLE_ADMIN) {
            Flight::redirect('/admin/dashboard');
            return;
        }

        if ((int) $user['role_id'] === self::ROLE_USER) {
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
        self::startSession();

        $req = Flight::request()->data;
        $nom = trim((string) ($req->nom ?? ''));
        $prenom = trim((string) ($req->prenom ?? ''));
        $email = strtolower(trim((string) ($req->email ?? '')));
        $password = (string) ($req->mot_de_passe ?? '');

        if ($nom === '' || $prenom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
            Flight::render('register', ['error' => 'Champs invalides.']);
            return;
        }

        if (UserModel::findByEmail($email)) {
            Flight::render('register', ['error' => 'Email déjà utilisé.']);
            return;
        }

        UserModel::create([
            'role_id' => self::ROLE_USER,
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email,
            'mot_de_passe' => $password,
            'actif' => 1,
        ]);

        Flight::redirect('/login');
    }

    public static function index(): void
    {
        helper::requireRole(self::ROLE_ADMIN);
        Flight::render('users/index', ['users' => UserModel::getAll()]);
    }

    public static function store(): void
    {
        helper::requireRole(self::ROLE_ADMIN);

        $req = Flight::request()->data;
        $nom = trim((string) ($req->nom ?? ''));
        $prenom = trim((string) ($req->prenom ?? ''));
        $email = strtolower(trim((string) ($req->email ?? '')));
        $password = (string) ($req->mot_de_passe ?? '');
        $roleId = (int) ($req->role_id ?? self::ROLE_USER);

        if (!in_array($roleId, [self::ROLE_ADMIN, self::ROLE_USER], true)) {
            $roleId = self::ROLE_USER;
        }

        if ($nom !== '' && $prenom !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($password) >= 6 && !UserModel::findByEmail($email)) {
            UserModel::create([
                'role_id' => $roleId,
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email,
                'mot_de_passe' => $password,
                'actif' => 1,
            ]);
        }

        Flight::redirect('/users');
    }

    public static function update(int $id): void
    {
        helper::requireRole(self::ROLE_ADMIN);

        $req = Flight::request()->data;
        $nom = trim((string) ($req->nom ?? ''));
        $prenom = trim((string) ($req->prenom ?? ''));
        $email = strtolower(trim((string) ($req->email ?? '')));
        $roleId = (int) ($req->role_id ?? self::ROLE_USER);

        if (!in_array($roleId, [self::ROLE_ADMIN, self::ROLE_USER], true)) {
            $roleId = self::ROLE_USER;
        }

        if ($id > 0 && $nom !== '' && $prenom !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $existing = UserModel::findByEmail($email);
            if (!$existing || (int) $existing['id'] === $id) {
                UserModel::update($id, [
                    'role_id' => $roleId,
                    'nom' => $nom,
                    'prenom' => $prenom,
                    'email' => $email,
                    'mot_de_passe' => (string) ($req->mot_de_passe ?? ''),
                    'actif' => !empty($req->actif) ? 1 : 0,
                ]);
            }
        }

        Flight::redirect('/users');
    }

    public static function destroy(int $id): void
    {
        helper::requireRole(self::ROLE_ADMIN);
        self::startSession();

        if ($id > 0 && $id !== (int) ($_SESSION['user_id'] ?? 0)) {
            UserModel::softDelete($id);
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

        $email = strtolower(trim((string) (Flight::request()->data->email ?? '')));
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
        $_SESSION['reset_expires'] = time() + 900;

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
            && hash_equals((string) $_SESSION['reset_token'], $token)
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
            && hash_equals((string) $_SESSION['reset_token'], $token)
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