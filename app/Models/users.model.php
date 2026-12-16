<?php
//Joan Díaz Pérez - DAW2
// Consultes d'usuaris: autenticació, perfil, recordatori i recuperació de contrasenya.
require_once __DIR__ . '/../Core/db_conn.php';

class Users
{
    private PDO $db;

    // Guarda la connexió PDO per fer les consultes.
    public function __construct()
    {
        $this->db = Database::getConnexio();
    }

    // Busca un usuari pel correu o pel nom d'usuari (s'usa al login).
    public function buscarPerIdentificador(string $identificador): array|false
    {
        $stmt = $this->db->prepare(
            'SELECT id, usermail, username, password, admin
             FROM usuaris
             WHERE usermail = :usermail OR username = :username
             LIMIT 1'
        );
        $stmt->execute([
            'usermail' => $identificador,
            'username' => $identificador,
        ]);
        return $stmt->fetch();
    }

    // Busca un usuari pel correu (per comprovar duplicats).
    public function buscarPerEmail(string $email): array|false
    {
        $stmt = $this->db->prepare('SELECT id FROM usuaris WHERE usermail = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }

    // Busca un usuari pel nom d'usuari (per comprovar duplicats).
    public function buscarPerUsername(string $username): array|false
    {
        $stmt = $this->db->prepare('SELECT id FROM usuaris WHERE username = :username LIMIT 1');
        $stmt->execute(['username' => $username]);
        return $stmt->fetch();
    }

    // Crea un usuari nou amb la contrasenya ja encriptada (admin = 0 per defecte).
    public function register_user(string $username, string $email, string $passwordHash): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO usuaris (usermail, username, password, admin)
             VALUES (:mail, :user, :password, 0)'
        );
        $stmt->execute([
            'mail' => $email,
            'user' => $username,
            'password' => $passwordHash,
        ]);
        return $stmt->rowCount() > 0;
    }

    // Retorna la llista d'usuaris per al panell d'administració.
    public function llistarTots(): array
    {
        return $this->db->query(
            'SELECT id, usermail, username, admin, oauth_provider
             FROM usuaris
             ORDER BY id DESC'
        )->fetchAll();
    }

    // Retorna les dades del perfil de l'usuari autenticat.
    public function buscarPerId(int $id): array|false
    {
        $stmt = $this->db->prepare(
            'SELECT id, usermail, username, password, admin, oauth_provider
             FROM usuaris
             WHERE id = :id
             LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    // Comprova si el nom d'usuari ja el fa servir un altre usuari.
    public function existeixUsernameAltre(string $username, int $idExclòs): bool
    {
        $stmt = $this->db->prepare(
            'SELECT id FROM usuaris WHERE username = :username AND id <> :id LIMIT 1'
        );
        $stmt->execute(['username' => $username, 'id' => $idExclòs]);
        return $stmt->fetch() !== false;
    }

    // Comprova si el correu ja el fa servir un altre usuari.
    public function existeixEmailAltre(string $email, int $idExclòs): bool
    {
        $stmt = $this->db->prepare(
            'SELECT id FROM usuaris WHERE usermail = :email AND id <> :id LIMIT 1'
        );
        $stmt->execute(['email' => $email, 'id' => $idExclòs]);
        return $stmt->fetch() !== false;
    }

    // Actualitza el nom d'usuari i el correu del perfil.
    public function actualitzarPerfil(int $id, string $username, string $email): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE usuaris
             SET username = :username, usermail = :email
             WHERE id = :id'
        );
        $stmt->execute([
            'username' => $username,
            'email' => $email,
            'id' => $id,
        ]);
        return $stmt->rowCount() >= 0;
    }

    // Esborra un usuari. Les seves builds es conserven (articles.usuari_id passa a NULL per FK).
    public function esborrar(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM usuaris WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }

    // Desa el hash del token de la cookie "Recorda'm".
    public function desarTokenRecordatori(int $id, string $tokenHash): bool
    {
        $stmt = $this->db->prepare('UPDATE usuaris SET remember_token = :token WHERE id = :id');
        $stmt->execute(['token' => $tokenHash, 'id' => $id]);
        return $stmt->rowCount() > 0;
    }

    // Valida el token de "Recorda'm" i retorna l'usuari si coincideix.
    public function buscarPerTokenRecordatori(string $token, int $id): array|false
    {
        $stmt = $this->db->prepare(
            'SELECT id, username, admin FROM usuaris
             WHERE id = :id AND remember_token = :token LIMIT 1'
        );
        $stmt->execute(['id' => $id, 'token' => hash('sha256', $token)]);
        return $stmt->fetch();
    }

    // Elimina el token de "Recorda'm" (en tancar sessió).
    public function esborrarTokenRecordatori(int $id): bool
    {
        $stmt = $this->db->prepare('UPDATE usuaris SET remember_token = NULL WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }

    // Desa el token de recuperació de contrasenya amb caducitat d'1 hora.
    public function desarTokenRecuperacio(int $id, string $tokenHash): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE usuaris
             SET reset_token = :token, reset_expiry = DATE_ADD(NOW(), INTERVAL 1 HOUR)
             WHERE id = :id'
        );
        $stmt->execute(['token' => $tokenHash, 'id' => $id]);
        return $stmt->rowCount() > 0;
    }

    // Busca un usuari amb un token de recuperació vàlid (no caducat).
    public function buscarPerTokenRecuperacio(string $token): array|false
    {
        $stmt = $this->db->prepare(
            'SELECT id, usermail FROM usuaris
             WHERE reset_token = :token AND reset_expiry > NOW() LIMIT 1'
        );
        $stmt->execute(['token' => hash('sha256', $token)]);
        return $stmt->fetch();
    }

    // Actualitza la contrasenya i invalida el token de recuperació.
    public function actualitzarContrasenya(int $id, string $passwordHash): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE usuaris
             SET password = :password, reset_token = NULL, reset_expiry = NULL
             WHERE id = :id'
        );
        $stmt->execute(['password' => $passwordHash, 'id' => $id]);
        return $stmt->rowCount() > 0;
    }

    // Busca un usuari pel proveïdor OAuth i l'identificador del proveïdor.
    public function buscarPerOAuth(string $provider, string $providerUid): array|false
    {
        $stmt = $this->db->prepare(
            'SELECT id, usermail, username, admin
        FROM usuaris
        WHERE oauth_provider = :provider AND oauth_uid = :uid
        LIMIT 1'
        );
        $stmt->execute(['provider' => $provider, 'uid' => $providerUid]);
        return $stmt->fetch();
    }

    // Crea un usuari nou provinent d'OAuth (sense contrasenya local).
    public function registrarOAuth(string $email, string $username, string $provider, string $providerUid): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO usuaris (usermail, username, password, admin, oauth_provider, oauth_uid)
         VALUES (:usermail, :username, NULL, 0, :provider, :uid)'
        );
        $stmt->execute([
            'usermail' => $email,
            'username' => $username,
            'provider' => $provider,
            'uid' => $providerUid,
        ]);
        return (int) $this->db->lastInsertId();
    }

    // Enllaça un compte OAuth a un usuari existent.
    public function vincularOAuth(int $id, string $provider, string $providerUid): void
    {
        $stmt = $this->db->prepare(
            'UPDATE usuaris
         SET oauth_provider = :provider, oauth_uid = :uid
         WHERE id = :id'
        );
        $stmt->execute(['provider' => $provider, 'uid' => $providerUid, 'id' => $id]);
    }
}