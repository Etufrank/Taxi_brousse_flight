PRAGMA foreign_keys = ON;
BEGIN IMMEDIATE;

ALTER TABLE utilisateur ADD COLUMN email_verified_at TEXT DEFAULT NULL;
ALTER TABLE utilisateur ADD COLUMN pending_email TEXT DEFAULT NULL;

UPDATE utilisateur
SET email_verified_at = COALESCE(email_verified_at, created_at)
WHERE deleted_at IS NULL;

CREATE UNIQUE INDEX IF NOT EXISTS uq_utilisateur_pending_email
    ON utilisateur (LOWER(pending_email))
    WHERE pending_email IS NOT NULL;

CREATE TABLE IF NOT EXISTS password_reset_token (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    utilisateur_id INTEGER NOT NULL,
    token_hash TEXT NOT NULL UNIQUE,
    expires_at TEXT NOT NULL,
    used_at TEXT DEFAULT NULL,
    created_at TEXT NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateur(id) ON DELETE CASCADE
);
CREATE INDEX IF NOT EXISTS idx_password_reset_user
    ON password_reset_token (utilisateur_id, expires_at);

CREATE TABLE IF NOT EXISTS email_verification_token (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    utilisateur_id INTEGER NOT NULL,
    email_to_verify TEXT NOT NULL,
    token_hash TEXT NOT NULL UNIQUE,
    expires_at TEXT NOT NULL,
    used_at TEXT DEFAULT NULL,
    created_at TEXT NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateur(id) ON DELETE CASCADE
);
CREATE INDEX IF NOT EXISTS idx_email_verification_user
    ON email_verification_token (utilisateur_id, expires_at);

CREATE TABLE IF NOT EXISTS auth_request_limit (
    email_hash TEXT NOT NULL,
    action TEXT NOT NULL CHECK (action IN ('password_reset', 'email_verification')),
    window_started_at TEXT NOT NULL,
    request_count INTEGER NOT NULL DEFAULT 0 CHECK (request_count >= 0),
    PRIMARY KEY (email_hash, action)
);

CREATE TABLE IF NOT EXISTS audit_log (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    actor_user_id INTEGER DEFAULT NULL,
    action TEXT NOT NULL,
    target_type TEXT DEFAULT NULL,
    target_id INTEGER DEFAULT NULL,
    details TEXT DEFAULT NULL,
    created_at TEXT NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (actor_user_id) REFERENCES utilisateur(id) ON DELETE SET NULL
);
CREATE INDEX IF NOT EXISTS idx_audit_log_created
    ON audit_log (created_at DESC, id DESC);
CREATE INDEX IF NOT EXISTS idx_audit_log_action
    ON audit_log (action, created_at DESC);

CREATE TABLE IF NOT EXISTS reservation_status_history (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    reservation_id INTEGER NOT NULL,
    old_status TEXT NOT NULL CHECK (old_status IN ('confirmee', 'annulee')),
    new_status TEXT NOT NULL CHECK (new_status IN ('confirmee', 'annulee')),
    changed_by INTEGER DEFAULT NULL,
    created_at TEXT NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (reservation_id) REFERENCES reservation(id) ON DELETE CASCADE,
    FOREIGN KEY (changed_by) REFERENCES utilisateur(id) ON DELETE SET NULL
);
CREATE INDEX IF NOT EXISTS idx_reservation_status_history
    ON reservation_status_history (reservation_id, created_at, id);

COMMIT;
