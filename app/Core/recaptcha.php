<?php
//Joan Díaz Pérez - DAW2
/**
 * Verificació de reCAPTCHA v2 i control d'intents de login.
 */

/** Nombre d'intents fallits abans d'exigir reCAPTCHA. */
function recaptchaLlindar(): int
{
    return 3;
}

/** Indica si cal mostrar i validar el reCAPTCHA en aquest intent. */
function recaptchaRequerit(): bool
{
    return ((int) ($_SESSION['login_attempts'] ?? 0)) >= recaptchaLlindar();
}

/** Retorna la clau de lloc (site key) de reCAPTCHA. */
function recaptchaSiteKey(): string
{
    $key = $_ENV['RECAPTCHA_SITE_KEY'] ?? getenv('RECAPTCHA_SITE_KEY') ?: '';
    return is_string($key) ? trim($key) : '';
}

/**
 * Verifica la resposta del reCAPTCHA v2 contra l'API de Google.
 *
 * @param string      $response Token rebut al camp g-recaptcha-response.
 * @param string|null $ip       IP del client (opcional, recomanat).
 */
function verificarRecaptcha(string $response, ?string $ip = null): bool
{
    // Llegeix la clau secreta del .env; si falta, no es pot verificar.
    $secret = $_ENV['RECAPTCHA_SECRET_KEY'] ?? getenv('RECAPTCHA_SECRET_KEY') ?: '';
    $secret = is_string($secret) ? trim($secret) : '';
    $response = trim($response);

    if ($secret === '' || $response === '') {
        return false;
    }

    $payload = [
        'secret' => $secret,
        'response' => $response,
    ];
    if ($ip !== null && $ip !== '') {
        $payload['remoteip'] = $ip;
    }

    // Envia el token rebut al formulari a l'API de verificació de Google.
    $ch = curl_init('https://www.google.com/recaptcha/api/siteverify');
    if ($ch === false) {
        return false;
    }

    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query($payload),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
    ]);

    $result = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($result === false || $status < 200 || $status >= 300) {
        return false;
    }

    $data = json_decode((string) $result, true);
    if (!is_array($data)) {
        return false;
    }

    return !empty($data['success']);
}
