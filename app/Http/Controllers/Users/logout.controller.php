<?php
//Joan Díaz Pérez - DAW2
/**
 * Tanca la sessió, elimina la cookie de recordatori i torna a la portada.
 */
require_once __DIR__ . '/../../../Core/auth.php';

iniciarSessio();
tancarSessioUsuari();

header('Location: ' . url('/'));
exit;
