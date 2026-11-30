# Canvis: filtres automàtics i visibilitat de builds

Data: 2026-11-25

## Resum

S'han aplicat dos canvis sol·licitats:

1. **Filtres amb actualització automàtica (JS)**: els filtres de la portada s'apliquen sense haver de prémer manualment el botó de cerca en tots els casos.
2. **Visibilitat de builds**: un usuari autenticat veu **tots** els builds, però només pot **editar/esborrar** els seus.

## Fitxers modificats

### 1) `app/Http/Controllers/Article/paginacio.controller.php`

- **Abans**: si l'usuari estava autenticat, es passava `$usuariId` a `comptarArticles()` i `returnPage()`, de manera que només es mostraven els seus builds.
- **Ara**: es passa `null` com a filtre d'usuari a `comptarArticles()` i `returnPage()`, així la portada mostra tots els builds per a tothom.
- S'ha actualitzat el comentari de capçalera per reflectir el nou comportament.
- Es manté `$usuariId` per calcular quins builds ha marcat amb *like* (`idsLikedPerUsuari`).

### 2) `resources/views/Article/paginacio.php`

- **Filtres automàtics (JS)**:
  - S'ha afegit `id="filters-form"` al formulari de filtres.
  - S'ha afegit un script al final de la pàgina que:
    - fa `submit` automàtic quan canvia un `select` (`rol`, `order`);
    - fa `submit` amb *debounce* de 500 ms quan l'usuari escriu en inputs de text (`titol`, `autor`, `reaccio`);
    - elimina el paràmetre `page` abans d'enviar per tornar a la pàgina 1 quan canvien els filtres.
- **Visibilitat d'accions**:
  - Abans: es mostraven botons Edita/Esborra a qualsevol usuari autenticat (`$esAutenticat`).
  - Ara: només es mostren si l'usuari autenticat és l'autor del build:  
    `$esAutenticat && (int) ($article['usuari_id'] ?? 0) === (int) $usuariId`
- **Text UI**: s'ha canviat `Els teus builds · <usuari>` per `Hola, <usuari>` per evitar la impressió que la llista està filtrada per propietari.

### 3) `resources/views/partials/navbar.php`

- S'ha canviat el botó `Els meus articles` per `Inici`, ja que la portada mostra tots els builds.

## Comportament actual

- **Anònim**: veu tots els builds, pot filtrar, no pot editar/esborrar.
- **Autenticat**: veu tots els builds, pot filtrar, pot crear builds, i només veu els botons Edita/Esborra als builds que són seus.
- **Seguretat**: no s'ha tocat la comprovació de propietat al backend (`article.controller.php`, `build_form.controller.php`, `Article::modificarPerId/esborrarPerId/esPropietari`), que continua validant l'autor a la BDD.

## Notes

- Els filtres de text fan recàrrega de pàgina després de 500 ms sense escriure; això implica pèrdua de focus. Si es vol evitar, caldria passar a filtrat AJAX.
- El comptador `art_ppagina` segueix sent 6 (valor existent al controlador); no s'ha modificat.