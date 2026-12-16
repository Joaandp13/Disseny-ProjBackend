<?php
//Joan Díaz Pérez - DAW2
/**
 * Tanca la sessió, elimina la cookie de recordatori i torna a la portada.
 */
require_once __DIR__ . '/../../../Core/auth.php';

iniciarSessio();
// Tanca la sessió i elimina la cookie "Recorda'm".
tancarSessioUsuari();

header('Location: ' . url('/'));
exit;
