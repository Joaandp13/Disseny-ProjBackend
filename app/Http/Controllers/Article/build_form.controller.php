<?php
//Joan Díaz Pérez - DAW2
require_once __DIR__ . '/../../../Core/auth.php';
require_once __DIR__ . '/../../../Core/format.php';
require_once __DIR__ . '/../../../Models/article.model.php';
require_once __DIR__ . '/../../../Models/personatge.model.php';

iniciarSessio();

// Formulari protegit: cal iniciar sessió per crear o editar builds.
$usuariId = idUsuariActual();
if ($usuariId === null) {
    posarFlash('error', 'Has d\'iniciar sessió per gestionar builds.');
    header('Location: ' . url('/login'));
    exit;
}

$edicio = false;
$article = null;
$id = 0;

if (isset($_GET['id'])) {
    $id = filter_var($_GET['id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false) {
        posarFlash('error', 'L\'identificador del build no és vàlid.');
        header('Location: ' . url('/'));
        exit;
    }

    $model = new Article();
    // Carrega la build existent per omplir el formulari en mode edició.
    $article = $model->cercarPerId((int) $id);
    if ($article === false || !$model->esPropietari((int) $id, $usuariId)) {
        posarFlash('error', 'No s\'ha trobat el build o no ets el seu autor.');
        header('Location: ' . url('/'));
        exit;
    }
    $edicio = true;
}

// Dades recuperades després d'un error de validació (PRG amb flash).
$old = $_SESSION['build_old'] ?? null;
unset($_SESSION['build_old']);

$personatges = (new Personatge())->llistarSeleccionables();

require __DIR__ . '/../../../../resources/views/Article/formBuild.php';
