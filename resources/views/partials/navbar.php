<?php
//Joan Díaz Pérez - DAW2
require_once __DIR__ . '/../../../app/Core/auth.php';

$scriptDirectory = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
$basePath = preg_replace('~/view/(Users|Article)$~', '', rtrim($scriptDirectory, '/'));
// Navegació bàsica de les pàgines simples.
$autenticat = usuariAutenticat();
?>
<header class="site-header">
  <nav class="site-nav" aria-label="Navegació principal">
    <a class="site-brand" href="<?php echo url('/'); ?>">ArchonsPosts</a>
    <div class="site-nav-links">
      <?php if ($autenticat): ?>
        <span class="nav-user"><?php echo htmlspecialchars('Hola, ' . nomUsuariActual(), ENT_QUOTES, 'UTF-8'); ?></span>
        <a class="button" href="<?php echo url('/'); ?>">Inici</a>
        <a class="button button-secondary" href="<?php echo url('/logout'); ?>">Tancar sessió</a>
      <?php else: ?>
        <a class="button button-secondary" href="<?php echo url('/login'); ?>">Iniciar sessió</a>
        <a class="button" href="<?php echo url('/register'); ?>">Registrar-se</a>
      <?php endif; ?>
    </div>
  </nav>
</header>
