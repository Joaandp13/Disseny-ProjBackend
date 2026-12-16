<?php
//Joan Díaz Pérez - DAW2
// Controlador d'administració d'usuaris: llista i permet esborrar usuaris no admins.
require_once __DIR__ . '/../../../Core/auth.php';
require_once __DIR__ . '/../../../Core/validacio.php';
require_once __DIR__ . '/../../../Models/users.model.php';

iniciarSessio();

// Només els administradors poden gestionar usuaris.
if (!esAdminActual()) {
    posarFlash('error', 'Només un administrador pot gestionar els usuaris.');
    header('Location: ' . url('/'));
    exit;
}

$model = new Users();
$errors = [];
$missatge = '';
$idActual = (int) idUsuariActual();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = textNet($_POST['action'] ?? null);
    // Valida l'ID rebut pel formulari abans de tocar la BD.
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    if ($action !== 'delete') {
        $errors[] = 'L\'acció indicada no és vàlida.';
    } elseif ($id === false) {
        $errors[] = 'L\'identificador de l\'usuari no és vàlid.';
    } elseif ((int) $id === $idActual) {
        // Un admin no es pot esborrar a si mateix.
        $errors[] = 'No pots esborrar el teu propi usuari.';
    } else {
        $usuari = $model->buscarPerId((int) $id);

        if ($usuari === false) {
            $errors[] = 'L\'usuari no existeix.';
        } elseif ((int) ($usuari['admin'] ?? 0) === 1) {
            // No es permet esborrar cap administrador.
            $errors[] = 'No es pot esborrar un usuari administrador.';
        } elseif ($model->esborrar((int) $id)) {
            $missatge = 'Usuari esborrat correctament. Les seves builds s\'han conservat com a "Usuari eliminat".';
        } else {
            $errors[] = 'No s\'ha pogut esborrar l\'usuari.';
        }
    }
}

$usuaris = $model->llistarTots();

require __DIR__ . '/../../../../resources/views/Admin/usuaris.php';
