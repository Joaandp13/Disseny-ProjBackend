<?php
/**
 * Joan Diaz - Pràctica 04
 *
 * Controlador de la fitxa d'un build.
 */
require_once __DIR__ . '/../../../Core/auth.php';
require_once __DIR__ . '/../../../Core/format.php';
require_once __DIR__ . '/../../../Models/article.model.php';

iniciarSessio();

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false) {
    posarFlash('error', 'L\'identificador del build no és vàlid.');
    header('Location: /');
    exit;
}

$article = false;
$model = new Article();
try {
    $article = $model->cercarPerId((int) $id);
} catch (PDOException $error) {
    error_log($error->getMessage());
    posarFlash('error', 'No s\'ha pogut carregar el build.');
}

if ($article === false) {
    posarFlash('error', 'No s\'ha trobat el build.');
    header('Location: /');
    exit;
}

$idBuild = (int) $id;
$usuariId = idUsuariActual();
$esPropietari = $usuariId !== null && $model->esPropietari($idBuild, $usuariId);

require __DIR__ . '/../../../../resources/views/Article/build.php';
