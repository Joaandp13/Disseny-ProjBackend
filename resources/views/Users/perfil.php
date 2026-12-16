<?php
//Joan Díaz Pérez - DAW2
// Vista del perfil: formularis per editar dades i canviar/establir contrasenya.
require_once __DIR__ . '/../../../app/Core/auth.php';

// La vista només es carrega des del controlador.
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    header('Location: ' . url('/perfil'));
    exit;
}

$flash = treureFlash();
$teContrasenyaLocal = isset($teContrasenyaLocal) ? (bool) $teContrasenyaLocal : true;
$esOAuthSenseContrasenya = isset($esOAuthSenseContrasenya) ? (bool) $esOAuthSenseContrasenya : false;
$valors = isset($valors) && is_array($valors) ? $valors : ['username' => '', 'email' => ''];
$errors = isset($errors) && is_array($errors) ? $errors : [];
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>El meu perfil — Archons Posts</title>
    <link rel="icon" href="<?php echo url('/img/icons/alien-icon.svg'); ?>" type="image/svg+xml">
    <link href="https://fonts.googleapis.com/css2?family=Lilita+One&family=Orbitron:wght@400;500&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="<?php echo url('/css/accessibility.css'); ?>">
    <script>
        tailwind.config = {
            theme: { extend: {
                colors: {
                    bg: "#10152A", panel: "#262D52", alt: "#323A6E", head: "#1A2040",
                    field: "#343C73", gold: "#EBB74A", muted: "#A7B0DC", amber: "#8A5B25", pill: "#D3D4DA"
                },
                fontFamily: { main: ["Lilita One", "sans-serif"], logo: ["Orbitron", "sans-serif"] }
            } }
        }
    </script>
</head>
<body class="min-h-screen flex flex-col bg-bg text-white font-main">

<a href="#main" class="skip-link">Vés al contingut principal</a>

<?php require __DIR__ . '/../partials/site-header.php'; ?>

<main id="main" class="flex-1 w-full max-w-3xl mx-auto px-4 py-8">
    <h1 class="text-2xl sm:text-3xl text-gold">El meu perfil</h1>
    <p class="mt-2 text-sm text-muted">Actualitza les teves dades de compte.</p>

    <?php if ($flash !== []): ?>
        <p role="status" class="mt-4 text-sm text-white border border-gold rounded-full px-4 py-2">
            <?php echo htmlspecialchars((string) $flash['missatge'], ENT_QUOTES, 'UTF-8'); ?>
        </p>
    <?php endif; ?>

    <?php if ($errors !== []): ?>
        <ul role="alert" class="mt-4 text-sm text-white border border-red-400 rounded-lg px-4 py-2 list-disc pl-8">
            <?php foreach ($errors as $error): ?>
                <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <section aria-labelledby="dades-perfil" class="mt-6 rounded-xl border border-[#323a6b] bg-panel p-5 sm:p-7">
        <h2 id="dades-perfil" class="text-xl text-gold mb-4">Dades del perfil</h2>
        <form method="post" action="<?php echo url('/perfil'); ?>">
            <fieldset class="min-w-0 border-0 p-0 m-0">
                <legend class="sr-only">Dades del perfil</legend>
                <input type="hidden" name="accio" value="perfil">

                <label for="username" class="block mt-3 mb-2 ml-1 text-base text-gold">Nom d'usuari</label>
                <input id="username" name="username" type="text" autocomplete="username" required
                       value="<?php echo htmlspecialchars((string) $valors['username'], ENT_QUOTES, 'UTF-8'); ?>"
                       aria-invalid="<?php echo $errors !== [] ? 'true' : 'false'; ?>"
                       class="w-full h-12 px-5 text-sm text-white placeholder:text-muted bg-field border border-gold rounded-full">

                <label for="email" class="block mt-5 mb-2 ml-1 text-base text-gold">Correu electrònic</label>
                <input id="email" name="email" type="email" autocomplete="email" required
                       value="<?php echo htmlspecialchars((string) $valors['email'], ENT_QUOTES, 'UTF-8'); ?>"
                       aria-invalid="<?php echo $errors !== [] ? 'true' : 'false'; ?>"
                       class="w-full h-12 px-5 text-sm text-white placeholder:text-muted bg-field border border-gold rounded-full">

                <button type="submit" class="mt-6 px-6 h-10 bg-amber hover:bg-[#a66d2d] text-white text-sm rounded-full border-0 cursor-pointer">
                    Desa els canvis
                </button>
            </fieldset>
        </form>
    </section>

    <section aria-labelledby="canvi-contrasenya" class="mt-6 rounded-xl border border-[#323a6b] bg-panel p-5 sm:p-7">
        <h2 id="canvi-contrasenya" class="text-xl text-gold mb-2">
            <?php echo $teContrasenyaLocal ? 'Canvia la contrasenya' : 'Estableix una contrasenya local'; ?>
        </h2>

        <?php if ($esOAuthSenseContrasenya): ?>
            <p class="mb-4 text-sm text-muted">
                Has iniciat sessió amb un proveïdor extern i encara no tens contrasenya local.
                Pots establir-ne una per iniciar sessió també amb el teu correu o nom d'usuari i contrasenya.
            </p>
        <?php endif; ?>

        <form method="post" action="<?php echo url('/perfil'); ?>">
            <fieldset class="min-w-0 border-0 p-0 m-0">
                <legend class="sr-only"><?php echo $teContrasenyaLocal ? 'Canvi de contrasenya' : 'Establir contrasenya local'; ?></legend>
                <input type="hidden" name="accio" value="password">

                <?php if ($teContrasenyaLocal): ?>
                    <label for="current_password" class="block mt-3 mb-2 ml-1 text-base text-gold">Contrasenya actual</label>
                    <input id="current_password" name="current_password" type="password" autocomplete="current-password" required
                           class="w-full h-12 px-5 text-sm text-white placeholder:text-muted bg-field border border-gold rounded-full">
                <?php endif; ?>

                <label for="password" class="block mt-5 mb-2 ml-1 text-base text-gold">Contrasenya nova</label>
                <input id="password" name="password" type="password" autocomplete="new-password" required
                       aria-describedby="password-help"
                       class="w-full h-12 px-5 text-sm text-white placeholder:text-muted bg-field border border-gold rounded-full">
                <p id="password-help" class="mt-2 ml-1 text-xs text-muted">Mínim 8 caràcters, una majúscula, una minúscula i un número.</p>

                <label for="password2" class="block mt-5 mb-2 ml-1 text-base text-gold">Repeteix la contrasenya nova</label>
                <input id="password2" name="password2" type="password" autocomplete="new-password" required
                       class="w-full h-12 px-5 text-sm text-white placeholder:text-muted bg-field border border-gold rounded-full">

                <button type="submit" class="mt-6 px-6 h-10 bg-amber hover:bg-[#a66d2d] text-white text-sm rounded-full border-0 cursor-pointer">
                    <?php echo $teContrasenyaLocal ? 'Canvia la contrasenya' : 'Estableix una contrasenya'; ?>
                </button>
            </fieldset>
        </form>
    </section>
</main>

<?php require __DIR__ . '/../partials/site-footer.php'; ?>

<script src="<?php echo url('/js/user-menu.js'); ?>"></script>
</body>
</html>
