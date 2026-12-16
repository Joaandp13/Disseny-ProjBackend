<?php
//Joan Díaz Pérez - DAW2
// Vista d'administració d'usuaris: llistat i acció d'esborrar.
require_once __DIR__ . '/../../../app/Core/auth.php';

if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    header('Location: ' . url('/usuaris'));
    exit;
}

// Missatge flash (èxit/error) després d'una acció d'administració.
$flash = treureFlash();
$errors = isset($errors) && is_array($errors) ? $errors : [];
$missatge = isset($missatge) && is_string($missatge) ? $missatge : '';
$usuaris = isset($usuaris) && is_array($usuaris) ? $usuaris : [];
$idActual = (int) idUsuariActual();
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Usuaris — Archons Posts</title>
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

<main id="main" class="flex-1 w-full max-w-6xl mx-auto px-4 py-8">
    <h1 class="text-2xl sm:text-3xl text-gold">Usuaris</h1>
    <p class="mt-2 text-sm text-muted">Llistat d'usuaris registrats. Els administradors no es poden esborrar.</p>

    <?php if ($flash !== []): ?>
        <p role="status" class="mt-4 text-sm text-white border border-gold rounded-full px-4 py-2">
            <?php echo htmlspecialchars((string) $flash['missatge'], ENT_QUOTES, 'UTF-8'); ?>
        </p>
    <?php endif; ?>

    <?php if ($missatge !== ''): ?>
        <p role="status" class="mt-4 text-sm text-white border border-gold rounded-full px-4 py-2">
            <?php echo htmlspecialchars($missatge, ENT_QUOTES, 'UTF-8'); ?>
        </p>
    <?php endif; ?>

    <?php if ($errors !== []): ?>
        <ul role="alert" class="mt-4 text-sm text-white border border-red-400 rounded-lg px-4 py-2 list-disc pl-8">
            <?php foreach ($errors as $error): ?>
                <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <section aria-labelledby="llistat-usuaris" class="mt-6 rounded-xl border border-[#323a6b] bg-panel p-5">
        <h2 id="llistat-usuaris" class="text-xl text-gold mb-4">Usuaris registrats (<?php echo count($usuaris); ?>)</h2>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] border-collapse text-sm">
                <thead>
                    <tr class="bg-head text-left text-gold">
                        <th scope="col" class="px-3 py-2">ID</th>
                        <th scope="col" class="px-3 py-2">Usuari</th>
                        <th scope="col" class="px-3 py-2">Email</th>
                        <th scope="col" class="px-3 py-2">OAuth</th>
                        <th scope="col" class="px-3 py-2">Proveïdor</th>
                        <th scope="col" class="px-3 py-2">Rol</th>
                        <th scope="col" class="px-3 py-2">Accions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuaris as $usuari): ?>
                        <?php
                            $esAdmin = (int) ($usuari['admin'] ?? 0) === 1;
                            $esEllMateix = (int) $usuari['id'] === $idActual;
                            $proveidor = trim((string) ($usuari['oauth_provider'] ?? ''));
                            $teOAuth = $proveidor !== '';
                        ?>
                        <tr class="border-t border-[#323a6b] align-middle">
                            <td class="px-3 py-2 text-muted"><?php echo (int) $usuari['id']; ?></td>
                            <td class="px-3 py-2"><?php echo htmlspecialchars((string) ($usuari['username'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="px-3 py-2 text-muted break-all"><?php echo htmlspecialchars((string) ($usuari['usermail'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="px-3 py-2"><?php echo $teOAuth ? 'Sí' : 'No'; ?></td>
                            <td class="px-3 py-2 text-muted"><?php echo $teOAuth ? htmlspecialchars(ucfirst($proveidor), ENT_QUOTES, 'UTF-8') : '—'; ?></td>
                            <td class="px-3 py-2">
                                <?php if ($esAdmin): ?>
                                    <span class="rounded-full bg-gold/20 px-2 py-0.5 text-xs text-gold">Admin</span>
                                <?php else: ?>
                                    <span class="text-muted">Usuari</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-3 py-2">
                                <?php if ($esAdmin || $esEllMateix): ?>
                                    <span class="text-xs text-muted"><?php echo $esEllMateix ? 'Tu' : 'Protegit'; ?></span>
                                <?php else: ?>
                                    <form method="post" action="<?php echo url('/usuaris'); ?>" onsubmit="return confirm('Vols esborrar aquest usuari? Les seves builds es conservaran com a &quot;Usuari eliminat&quot;.');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo (int) $usuari['id']; ?>">
                                        <button type="submit" class="rounded-full border border-red-400 px-3 py-1 text-xs text-red-300 hover:bg-red-500/10">Esborra</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<?php require __DIR__ . '/../partials/site-footer.php'; ?>

<script src="<?php echo url('/js/user-menu.js'); ?>"></script>
</body>
</html>
