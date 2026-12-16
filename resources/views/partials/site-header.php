<?php
//Joan Díaz Pérez - DAW2
// Capçalera compartida: logo, navegació i menú d'usuari.
require_once __DIR__ . '/../../../app/Core/auth.php';

// Mostra opcions diferents segons si hi ha sessió iniciada.
$autenticat = usuariAutenticat();
?>
<header class="grid grid-cols-[1fr_auto_1fr] items-center px-6 py-3 bg-panel font-logo text-gold">
    <a href="<?php echo url('/'); ?>" aria-label="Archons Posts — Inici" class="flex items-center gap-2.5 justify-self-start">
        <span aria-hidden="true" class="block w-[26px] h-[29px] bg-gold" style="-webkit-mask: url('<?php echo url('/img/icons/alien-icon.svg'); ?>') center / contain no-repeat; mask: url('<?php echo url('/img/icons/alien-icon.svg'); ?>') center / contain no-repeat;"></span>
        <span class="text-lg tracking-wider hidden sm:inline">ARCHONS POSTS</span>
    </a>

    <nav aria-label="Secondary navigation" class="justify-self-center text-sm">
        <a href="newsletter.html" class="hover:underline">Newsletter</a>
    </nav>

    <nav aria-label="Main navigation" class="justify-self-end text-sm flex items-center gap-2">
        <?php if ($autenticat): ?>
            <!-- Menú desplegable de l'usuari autenticat. -->
            <details class="relative user-menu">
                <summary class="list-none cursor-pointer flex items-center gap-2 text-white hover:underline rounded px-1 py-1"
                         aria-haspopup="menu">
                    <span><?php echo htmlspecialchars(nomUsuariActual(), ENT_QUOTES, 'UTF-8'); ?></span>
                    <svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" class="h-4 w-4 text-gold" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 9l6 6 6-6" />
                    </svg>
                </summary>

                <ul class="absolute right-0 mt-2 min-w-48 rounded-lg border border-[#323a6b] bg-panel p-2 shadow-lg shadow-black/30 z-50"
                    role="menu" aria-label="Menú d'usuari">
                    <li role="none">
                        <a role="menuitem" href="<?php echo url('/perfil'); ?>" class="block rounded-md px-3 py-2 text-white hover:bg-alt hover:no-underline">
                            El meu perfil
                        </a>
                    </li>
                    <?php if (esAdminActual()): ?>
                        <li role="none">
                            <a role="menuitem" href="<?php echo url('/usuaris'); ?>" class="block rounded-md px-3 py-2 text-white hover:bg-alt hover:no-underline">
                                Usuaris
                            </a>
                        </li>
                        <li role="none">
                            <a role="menuitem" href="<?php echo url('/personatges'); ?>" class="block rounded-md px-3 py-2 text-white hover:bg-alt hover:no-underline">
                                Personatges
                            </a>
                        </li>
                    <?php endif; ?>
                    <li role="none" class="mt-1 border-t border-[#323a6b] pt-1">
                        <a role="menuitem" href="<?php echo url('/logout'); ?>" class="block rounded-md px-3 py-2 text-white hover:bg-alt hover:no-underline">
                            Tanca sessió
                        </a>
                    </li>
                </ul>
            </details>
        <?php else: ?>
            <a href="<?php echo url('/login'); ?>" class="hover:underline">Login</a> or <a href="<?php echo url('/register'); ?>" class="hover:underline">Register</a>
        <?php endif; ?>
    </nav>
</header>
