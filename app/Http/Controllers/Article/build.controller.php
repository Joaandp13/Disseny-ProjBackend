<?php
//Joan Díaz Pérez - DAW2
require_once __DIR__ . '/../../../Core/auth.php';
require_once __DIR__ . '/../../../Core/format.php';
require_once __DIR__ . '/../../../Models/article.model.php';

iniciarSessio();

// Valida l'ID rebut per query string abans de consultar la BD.
if ($id === false) {
    posarFlash('error', 'L\'identificador del build no és vàlid.');
    header('Location: ' . url('/'));
    exit;
}

$article = false;
$model = new Article();
try {
    // Carrega la build i els seus 4 personatges per mostrar la fitxa.
    $article = $model->cercarPerId((int) $id);
} catch (PDOException $error) {
    error_log($error->getMessage());
    posarFlash('error', 'No s\'ha pogut carregar el build.');
}

if ($article === false) {
    posarFlash('error', 'No s\'ha trobat el build.');
    header('Location: ' . url('/'));
    exit;
}

$idBuild = (int) $id;
$usuariId = idUsuariActual();
$esPropietari = $usuariId !== null && $model->esPropietari($idBuild, $usuariId);

require __DIR__ . '/../../../../resources/views/Article/build.php';
