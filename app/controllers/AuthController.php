<?php

namespace app\controllers;

use app\helpers\helper;
use app\helpers\MailOutbox;
use app\models\AuditLogModel;
use app\models\AuthSecurityModel;
use app\models\UserModel;
use Flight;

class AuthController
{
    private const ROLE_ADMIN = 1;
    private const ROLE_USER = 2;
    private const ROLE_MANAGER = 4;

    private static function startSession(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
    }

    public static function showLogin(): void
    {
        self::startSession();
        Flight::render('login', [
            'error' => null,
            'csrfToken' => helper::csrfToken(),
        ]);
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
            !in_array((int) $user['role_id'], [self::ROLE_ADMIN, self::ROLE_USER, self::ROLE_MANAGER], true) ||
            !password_verify($password, (string) $user['mot_de_passe_hash'])
        ) {
            AuditLogModel::record($user ? (int) $user['id'] : null, 'auth.login.failed');
            Flight::render('login', [
                'error' => 'Identifiants invalides.',
                'csrfToken' => helper::csrfToken(),
            ]);
            return;
        }

        if (empty($user['email_verified_at'])) {
            AuditLogModel::record((int) $user['id'], 'auth.login.unverified');
            Flight::render('login', [
                'error' => 'Veuillez vérifier votre adresse email avant de vous connecter.',
                'showVerificationResend' => true,
                'csrfToken' => helper::csrfToken(),
            ]);
            return;
        }

        session_regenerate_id(true);

        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['role_id'] = (int) $user['role_id'];
        $_SESSION['nom'] = (string) $user['nom'];
        $_SESSION['prenom'] = (string) $user['prenom'];
        $_SESSION['email'] = (string) $user['email'];
        AuditLogModel::record((int) $user['id'], 'auth.login.succeeded', 'user', (int) $user['id']);

        if ((int) $user['role_id'] === self::ROLE_ADMIN) {
            Flight::redirect('/admin/dashboard');
            return;
        }

        if (in_array((int) $user['role_id'], [self::ROLE_USER, self::ROLE_MANAGER], true)) {
            $pendingTripId = (int) ($_SESSION['trajet_en_attente'] ?? 0);
            if ($pendingTripId > 0) {
                unset($_SESSION['trajet_en_attente']);
                Flight::redirect('/reservation/' . $pendingTripId);
                return;
            }

            Flight::redirect('/clients/accueil');
            return;
        }

        Flight::render('login', [
            'error' => 'Identifiants invalides.',
            'csrfToken' => helper::csrfToken(),
        ]);
    }

    public static function logout(): void
    {
        self::startSession();
        $userId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
        if ($userId !== null) {
            AuditLogModel::record($userId, 'auth.logout', 'user', $userId);
        }
        session_unset();
        session_destroy();
        Flight::redirect('/login');
    }

    public static function showRegister(): void
    {
        self::startSession();
        Flight::render('register', ['error' => null, 'success' => null, 'csrfToken' => helper::csrfToken()]);
    }

    public static function register(): void
    {
        self::startSession();

        $req = Flight::request()->data;
        if (!helper::isValidCsrfToken((string) ($req->csrf_token ?? ''))) {
            Flight::response()->status(403);
            Flight::render('403');
            return;
        }

        $nom = trim((string) ($req->nom ?? ''));
        $prenom = trim((string) ($req->prenom ?? ''));
        $email = strtolower(trim((string) ($req->email ?? '')));
        $password = (string) ($req->mot_de_passe ?? '');

        if ($nom === '' || $prenom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
            Flight::render('register', ['error' => 'Champs invalides.', 'csrfToken' => helper::csrfToken()]);
            return;
        }

        if (UserModel::emailIsInUse($email)) {
            Flight::render('register', ['error' => 'Email déjà utilisé.', 'csrfToken' => helper::csrfToken()]);
            return;
        }

        $userId = UserModel::create([
            'role_id' => self::ROLE_USER,
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email,
            'mot_de_passe' => $password,
            'actif' => 1,
        ]);

        $token = AuthSecurityModel::createEmailVerificationToken($userId, $email);
        MailOutbox::deliver(
            $email,
            'Vérifiez votre adresse email',
            MailOutbox::url('/verify-email?token=' . urlencode($token))
        );
        AuditLogModel::record($userId, 'auth.registration.created', 'user', $userId);
        Flight::render('register', [
            'error' => null,
            'success' => 'Compte créé. Consultez la boîte mail de test pour vérifier votre adresse avant de vous connecter.',
            'csrfToken' => helper::csrfToken(),
        ]);
    }

    public static function index(): void
    {
        helper::requireRole(self::ROLE_ADMIN);

        $query = Flight::request()->query;
        $filters = [
            'q' => (string) ($query->q ?? ''),
            'role_id' => (int) ($query->role_id ?? 0),
            'sort' => (string) ($query->sort ?? 'id'),
            'dir' => (string) ($query->dir ?? 'DESC'),
            'page' => (int) ($query->page ?? 1),
            'per_page' => 8,
        ];

        $result = UserModel::paginate($filters);

        Flight::render('users/index', [
            'users' => $result['items'],
            'pagination' => $result,
            'filters' => $filters,
            'csrfToken' => helper::csrfToken(),
        ]);
    }

    public static function store(): void
    {
        helper::requireRole(self::ROLE_ADMIN);

        $req = Flight::request()->data;
        if (!helper::isValidCsrfToken((string) ($req->csrf_token ?? ''))) {
            Flight::response()->status(403);
            Flight::render('403');
            return;
        }

        $nom = trim((string) ($req->nom ?? ''));
        $prenom = trim((string) ($req->prenom ?? ''));
        $email = strtolower(trim((string) ($req->email ?? '')));
        $password = (string) ($req->mot_de_passe ?? '');
        $roleId = (int) ($req->role_id ?? self::ROLE_USER);

        if (!in_array($roleId, [self::ROLE_ADMIN, self::ROLE_USER, self::ROLE_MANAGER], true)) {
            $roleId = self::ROLE_USER;
        }

        if ($nom !== '' && $prenom !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($password) >= 6 && !UserModel::emailIsInUse($email)) {
            $userId = UserModel::create([
                'role_id' => $roleId,
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email,
                'mot_de_passe' => $password,
                'actif' => 1,
            ]);
            $token = AuthSecurityModel::createEmailVerificationToken($userId, $email);
            MailOutbox::deliver(
                $email,
                'Vérifiez votre adresse email',
                MailOutbox::url('/verify-email?token=' . urlencode($token))
            );
            AuditLogModel::record((int) $_SESSION['user_id'], 'admin.user.created', 'user', $userId, [
                'role_id' => $roleId,
            ]);
        }

        Flight::redirect('/users');
    }

    public static function update(int $id): void
    {
        helper::requireRole(self::ROLE_ADMIN);

        $req = Flight::request()->data;
        if (!helper::isValidCsrfToken((string) ($req->csrf_token ?? ''))) {
            Flight::response()->status(403);
            Flight::render('403');
            return;
        }

        $nom = trim((string) ($req->nom ?? ''));
        $prenom = trim((string) ($req->prenom ?? ''));
        $email = strtolower(trim((string) ($req->email ?? '')));
        $roleId = (int) ($req->role_id ?? self::ROLE_USER);

        if (!in_array($roleId, [self::ROLE_ADMIN, self::ROLE_USER, self::ROLE_MANAGER], true)) {
            $roleId = self::ROLE_USER;
        }

        if ($id > 0 && $nom !== '' && $prenom !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            if (!UserModel::emailIsInUse($email, $id)) {
                $before = UserModel::findById($id);
                $isSelf = $id === (int) ($_SESSION['user_id'] ?? 0);
                UserModel::update($id, [
                    'role_id' => $isSelf ? self::ROLE_ADMIN : $roleId,
                    'nom' => $nom,
                    'prenom' => $prenom,
                    'email' => $email,
                    'mot_de_passe' => (string) ($req->mot_de_passe ?? ''),
                    'actif' => $isSelf || !empty($req->actif) ? 1 : 0,
                ]);
                if ($before && (int) $before['role_id'] !== $roleId && !$isSelf) {
                    AuditLogModel::record((int) $_SESSION['user_id'], 'admin.user.role_changed', 'user', $id, [
                        'old_role_id' => (int) $before['role_id'],
                        'new_role_id' => $roleId,
                    ]);
                }
                if ($before && (
                    strtolower((string) $before['email']) !== $email
                    || (string) ($before['pending_email'] ?? '') === $email
                )) {
                    $token = AuthSecurityModel::createEmailVerificationToken($id, $email);
                    MailOutbox::deliver(
                        $email,
                        'Confirmez votre nouvelle adresse email',
                        MailOutbox::url('/verify-email?token=' . urlencode($token))
                    );
                    AuditLogModel::record((int) $_SESSION['user_id'], 'admin.user.email_change_requested', 'user', $id);
                }
            }
        }

        Flight::redirect('/users');
    }

    public static function destroy(int $id): void
    {
        helper::requireRole(self::ROLE_ADMIN);
        self::startSession();

        $req = Flight::request()->data;
        if (!helper::isValidCsrfToken((string) ($req->csrf_token ?? ''))) {
            Flight::response()->status(403);
            Flight::render('403');
            return;
        }

        if ($id > 0 && $id !== (int) ($_SESSION['user_id'] ?? 0)) {
            if (UserModel::softDelete($id)) {
                AuditLogModel::record((int) $_SESSION['user_id'], 'admin.user.soft_deleted', 'user', $id);
            }
        }

        Flight::redirect('/users');
    }

    public static function showForgotPassword(): void
    {
        self::startSession();
        Flight::render('forgot_password', [
            'error' => null,
            'resetLink' => null,
            'csrfToken' => helper::csrfToken(),
        ]);
    }

    public static function sendResetLink(): void
    {
        self::startSession();
        $req = Flight::request()->data;
        $email = strtolower(trim((string) ($req->email ?? '')));
        $csrfToken = (string) ($req->csrf_token ?? '');
        if (!helper::isValidCsrfToken($csrfToken)) {
            Flight::response()->status(403);
            Flight::render('403');
            return;
        }

        if (filter_var($email, FILTER_VALIDATE_EMAIL) && AuthSecurityModel::allowRequest($email, 'password_reset')) {
            $user = UserModel::findByEmail($email);
            if ($user && (int) $user['actif'] === 1) {
                $token = AuthSecurityModel::createPasswordResetToken((int) $user['id']);
                MailOutbox::deliver(
                    $email,
                    'Réinitialisez votre mot de passe',
                    MailOutbox::url('/reset-password?token=' . urlencode($token))
                );
            }
        }

        AuditLogModel::record(null, 'auth.password_reset.requested');
        Flight::render('forgot_password', [
            'error' => 'Si un compte actif est associé à cette adresse, un lien de réinitialisation a été envoyé.',
            'resetLink' => null,
            'csrfToken' => helper::csrfToken(),
        ]);
    }

    public static function verifyEmail(): void
    {
        self::startSession();
        $token = (string) (Flight::request()->query->token ?? '');
        $userId = AuthSecurityModel::consumeEmailVerificationToken($token);
        if ($userId !== null) {
            AuditLogModel::record($userId, 'auth.email.verified', 'user', $userId);
            Flight::render('verify_email', ['message' => 'Votre adresse email est vérifiée. Vous pouvez vous connecter.']);
            return;
        }

        Flight::response()->status(400);
        Flight::render('verify_email', ['message' => 'Ce lien de vérification est invalide, expiré ou déjà utilisé.']);
    }

    public static function resendVerification(): void
    {
        self::startSession();
        $req = Flight::request()->data;
        if (!helper::isValidCsrfToken((string) ($req->csrf_token ?? ''))) {
            Flight::response()->status(403);
            Flight::render('403');
            return;
        }

        $email = strtolower(trim((string) ($req->email ?? '')));
        if (filter_var($email, FILTER_VALIDATE_EMAIL) && AuthSecurityModel::allowRequest($email, 'email_verification')) {
            $user = UserModel::findByEmail($email);
            if ($user && (int) $user['actif'] === 1 && empty($user['email_verified_at'])) {
                $targetEmail = (string) ($user['pending_email'] ?: $user['email']);
                $token = AuthSecurityModel::createEmailVerificationToken((int) $user['id'], $targetEmail);
                MailOutbox::deliver(
                    $targetEmail,
                    'Vérifiez votre adresse email',
                    MailOutbox::url('/verify-email?token=' . urlencode($token))
                );
            }
        }

        AuditLogModel::record(null, 'auth.email_verification.requested');
        Flight::render('verify_email', [
            'message' => 'Si un compte non vérifié correspond à cette adresse, un lien de vérification a été envoyé.',
        ]);
    }

    public static function showResetPassword(): void
    {
        self::startSession();

        $token = (string) (Flight::request()->query->token ?? '');
        $valid = AuthSecurityModel::isPasswordResetTokenValid($token);

        Flight::render('reset_password', [
            'error' => $valid ? null : 'Lien invalide ou expiré. Recommencez la demande.',
            'valid' => $valid,
            'token' => $token,
            'csrfToken' => helper::csrfToken(),
        ]);
    }

    public static function resetPassword(): void
    {
        self::startSession();

        $req = Flight::request()->data;
        $token = (string) ($req->token ?? '');
        $password = (string) ($req->mot_de_passe ?? '');
        $confirm = (string) ($req->confirmation ?? '');
        if (!helper::isValidCsrfToken((string) ($req->csrf_token ?? ''))) {
            Flight::response()->status(403);
            Flight::render('403');
            return;
        }

        $valid = AuthSecurityModel::isPasswordResetTokenValid($token);

        if (!$valid) {
            Flight::render('reset_password', [
                'error' => 'Session de réinitialisation expirée.',
                'valid' => false,
                'token' => '',
                'csrfToken' => helper::csrfToken(),
            ]);
            return;
        }

        if (strlen($password) < 6 || $password !== $confirm) {
            Flight::render('reset_password', [
                'error' => 'Mot de passe invalide (6 caractères min. et confirmation identique).',
                'valid' => true,
                'token' => $token,
                'csrfToken' => helper::csrfToken(),
            ]);
            return;
        }

        $userId = AuthSecurityModel::consumePasswordResetToken($token, $password);
        if ($userId === null) {
            Flight::render('reset_password', [
                'error' => 'Lien invalide, expiré ou déjà utilisé.',
                'valid' => false,
                'token' => '',
                'csrfToken' => helper::csrfToken(),
            ]);
            return;
        }

        AuditLogModel::record($userId, 'auth.password_reset.completed', 'user', $userId);
        Flight::redirect('/login');
    }
}