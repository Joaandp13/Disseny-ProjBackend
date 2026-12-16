<?php
//Joan Díaz Pérez - DAW2

require_once __DIR__ . '/../../../Core/auth.php';
require_once __DIR__ . '/../../../Core/validacio.php';
require_once __DIR__ . '/../../../Core/recaptcha.php';
require_once __DIR__ . '/../../../Models/users.model.php';

iniciarSessio();

// Un usuari ja autenticat no necessita tornar a iniciar sessió.
if (usuariAutenticat()) {
    header('Location: ' . url('/'));
    exit;
}

$errors = [];
$usuari = '';
$recordar = false;
$mostrarCaptcha = recaptchaRequerit();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuari = textNet($_POST['user'] ?? null);
    $contrasenya = is_string($_POST['pass'] ?? null) ? $_POST['pass'] : '';
    $recordar = isset($_POST['remember']) && $_POST['remember'] === '1';

    if ($usuari === '' || $contrasenya === '') {
        $errors[] = 'Has d\'introduir el nom d\'usuari o correu i la contrasenya.';
    }

    // Si ja s'ha arribat al llindar, el captcha és obligatori en aquest intent.
    if ($mostrarCaptcha && $errors === []) {
        $tokenRecaptcha = is_string($_POST['g-recaptcha-response'] ?? null)
            ? $_POST['g-recaptcha-response']
            : '';
        if (!verificarRecaptcha($tokenRecaptcha, $_SERVER['REMOTE_ADDR'] ?? null)) {
            $errors[] = 'Completa el reCAPTCHA correctament.';
        }
    }

    if ($errors === []) {
        try {
            $usuariTrobat = (new Users())->buscarPerIdentificador($usuari);

            // Missatge genèric per no revelar si el correu existeix o no.
            if ($usuariTrobat === false || !password_verify($contrasenya, (string) $usuariTrobat['password'])) {
                // Comptador d'errors en sessió; al llindar s'exigeix reCAPTCHA.
                $_SESSION['login_attempts'] = ((int) ($_SESSION['login_attempts'] ?? 0)) + 1;
                $mostrarCaptcha = recaptchaRequerit();
                $errors[] = 'El nom d\'usuari o la contrasenya no són correctes.';
            } else {
                unset($_SESSION['login_attempts']);
                iniciarSessioUsuari(
                    (int) $usuariTrobat['id'],
                    (string) $usuariTrobat['username'],
                    (int) $usuariTrobat['admin'],
                    $recordar
                );
                posarFlash('ok', 'Sessió iniciada correctament. Benvingut/da, ' . $usuariTrobat['username'] . '.');
                header('Location: ' . url('/'));
                exit;
            }
        } catch (PDOException $error) {
            error_log('Error en iniciar sessió: ' . $error->getMessage());
            $errors[] = 'No s\'ha pogut comprovar l\'usuari. Torna-ho a provar més tard.';
        }
    }
}

require __DIR__ . '/../../../../resources/views/Users/login.php';
