<?php
//Joan Díaz Pérez - DAW2
// Controlador del perfil: mostra i desa les dades de l'usuari autenticat.
require_once __DIR__ . '/../../../Core/auth.php';
require_once __DIR__ . '/../../../Core/validacio.php';
require_once __DIR__ . '/../../../Models/users.model.php';

iniciarSessio();
requerirUsuari(); // Només usuaris autenticats poden accedir al perfil.

$model = new Users();
$id = (int) idUsuariActual();
$usuari = $model->buscarPerId($id);

// Si l'usuari de la sessió ja no existeix, es tanca la sessió.
if ($usuari === false) {
    tancarSessioUsuari();
    posarFlash('error', 'No s\'ha trobat l\'usuari. Torna a iniciar sessió.');
    header('Location: ' . url('/login'));
    exit;
}

$errors = [];
$teContrasenyaLocal = is_string($usuari['password'] ?? null) && $usuari['password'] !== '';
$esOAuthSenseContrasenya = !$teContrasenyaLocal && is_string($usuari['oauth_provider'] ?? null) && $usuari['oauth_provider'] !== '';

// Valors inicials del formulari (es mantenen si hi ha errors).
$valors = [
    'username' => (string) ($usuari['username'] ?? ''),
    'email' => (string) ($usuari['usermail'] ?? ''),
];

// Desa els canvis del perfil o de la contrasenya segons l'acció enviada.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accio = textNet($_POST['accio'] ?? 'perfil');

    // Actualitza nom d'usuari i correu.
    if ($accio === 'perfil') {
        $valors['username'] = textNet($_POST['username'] ?? null);
        $valors['email'] = textNet($_POST['email'] ?? null);

        if (!nomUsuariValid($valors['username'])) {
            $errors[] = 'El nom d\'usuari ha de tenir entre 3 i 30 caràcters (lletres, números, punt, guió o guió baix).';
        } elseif ($model->existeixUsernameAltre($valors['username'], $id)) {
            $errors[] = 'Aquest nom d\'usuari ja existeix.';
        }

        if (!correuValid($valors['email'])) {
            $errors[] = 'L\'adreça de correu no és vàlida.';
        } elseif ($model->existeixEmailAltre($valors['email'], $id)) {
            $errors[] = 'Aquest correu ja està registrat.';
        }

        if ($errors === []) {
            try {
                $model->actualitzarPerfil($id, $valors['username'], $valors['email']);
                $_SESSION['username'] = $valors['username']; // Actualitza el nom visible al menú.
                posarFlash('ok', 'Perfil actualitzat correctament.');
                header('Location: ' . url('/perfil'));
                exit;
            } catch (PDOException $error) {
                error_log('Error en actualitzar el perfil: ' . $error->getMessage());
                $errors[] = 'No s\'ha pogut actualitzar el perfil. Torna-ho a provar més tard.';
            }
        }

    // Canvia o estableix la contrasenya.
    } elseif ($accio === 'password') {
        $actual = is_string($_POST['current_password'] ?? null) ? $_POST['current_password'] : '';
        $nova = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
        $nova2 = is_string($_POST['password2'] ?? null) ? $_POST['password2'] : '';

        // Si ja té contrasenya local, cal verificar l'actual. Si és OAuth sense contrasenya, no.
        if ($teContrasenyaLocal) {
            $hashActual = (string) $usuari['password'];
            if (!password_verify($actual, $hashActual)) {
                $errors[] = 'La contrasenya actual no és correcta.';
            }
        }

        $errorContrasenya = errorContrasenya($nova);
        if ($errorContrasenya !== null) {
            $errors[] = $errorContrasenya;
        }

        if ($nova !== $nova2) {
            $errors[] = 'Les contrasenyes noves no coincideixen.';
        }

        if ($errors === []) {
            try {
                $model->actualitzarContrasenya($id, password_hash($nova, PASSWORD_DEFAULT));
                posarFlash('ok', $teContrasenyaLocal
                    ? 'Contrasenya actualitzada correctament.'
                    : 'Contrasenya establerta correctament. Ja pots iniciar sessió també amb el teu correu o nom d\'usuari i contrasenya.');
                header('Location: ' . url('/perfil'));
                exit;
            } catch (PDOException $error) {
                error_log('Error en canviar la contrasenya: ' . $error->getMessage());
                $errors[] = 'No s\'ha pogut actualitzar la contrasenya. Torna-ho a provar més tard.';
            }
        }
    } else {
        $errors[] = 'L\'acció sol·licitada no és vàlida.';
    }
}

require __DIR__ . '/../../../../resources/views/Users/perfil.php';
