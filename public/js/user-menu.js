// Tanca el menú d'usuari en clicar fora o prémer Escape.
document.addEventListener('click', (event) => {
  document.querySelectorAll('details.user-menu[open]').forEach((menu) => {
    if (!menu.contains(event.target)) {
      menu.removeAttribute('open');
    }
  });
});

document.addEventListener('keydown', (event) => {
  if (event.key !== 'Escape') return;
  document.querySelectorAll('details.user-menu[open]').forEach((menu) => {
    menu.removeAttribute('open');
    const summary = menu.querySelector('summary');
    if (summary) summary.focus();
  });
});
