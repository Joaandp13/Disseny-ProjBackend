# Pràctica 04 — Archons Posts (builds de Genshin)

**Autor:** Joan Diaz

## Què s'ha fet

S'ha redissenyat la portada segons `accessible/index.html` (Tailwind CDN + `accessibility.css`) i s'ha convertit l'aplicació en una base de dades de **builds de 4 personatges**:

- **Portada (`index.php`):** banners i esdeveniments laterals, filtres funcionals i paginació de **5 builds per pàgina** (en lloc del «Load more» del disseny).
- **Filtres:** títol, autor, reacció, rol i ordre (`likes`, `views`, `recent`). Els filtres es conserven en enllaçar a les altres pàgines.
- **Targeta:** element deduït del personatge de la posició 1, 4 retrats amb el nom com a `alt`, rol, DPS compacte (`142000` → `142K`), reacció, autor, vistes i likes funcionals. El títol enllaça a `build.php`. Els likes són persistents per usuari autenticat (taula `article_likes`); els anònims són redirigits al login.
- **Ficha (`build.php?id=...`):** mostra tots els camps de la targeta, els 4 personatges amb posició/element/arma/rareza i la descripció (`cos`). Només l'autor veu «Edita» i «Esborra».
- **Formulari (`build_form.php`):** títol, descripció, reacció (obligatòria), rol, DPS enter i 4 personatges diferents. No es pot publicar si falta imatge, si un personatge no existeix o si es repeteix.
- **Catàleg admin (`personatges.php`):** pantalla web per afegir/editar/esborrar personatges; només accessible amb `admin = 1`. La foto es pot escriure a mà o pujar amb el selector de fitxers (PNG/WebP, màx. 2 MB, desat a `img/personatges/<id_externo>.ext`). Un personatge en ús no es pot esborrar.
- **Accés:** l'anònim veu tots els builds en lectura; l'usuari autenticat veu i gestiona només els seus. La propietat es comprova també a la SQL, no només a la interfície.
- **Login, registre, recuperació, sessió de 40 minuts i cookie «Recorda'm»** mantinguts de la pràctica anterior, amb redireccions relatives a l'arrel de `/NF1/` corregides.

No s'han afegit dades d'exemple: el catàleg i la llista de builds comencen buits.

## Base de dades

Taula `usuaris`: `id`, `usermail`, `username`, `password`, `admin`, `remember_token`, `reset_token`, `reset_expiry`.

Taula `personatges` (catàleg reutilitzable):

| Camp | Tipus | Observacions |
|---|---|---|
| `id` | int AI | identificador intern |
| `id_externo` | varchar(50), UNIQUE | slug amb guions baixos, p. ex. `raiden_shogun` |
| `nom` | varchar(100) | nom visible |
| `imatge` | varchar(255), nullable | ruta relativa; sense imatge no es pot publicar |
| `element` | ENUM | `anemo`, `cryo`, `dendro`, `electro`, `geo`, `hydro`, `pyro` |
| `rareza` | tinyint unsigned | només el número (4, 5...) |
| `arma` | ENUM | `Sword`, `Claymore`, `Polearm`, `Bow`, `Catalyst` |

Taula `articles` (un build): `id`, `titol`, `cos`, `usuari_id` (FK a `usuaris`, `ON DELETE SET NULL`), `reaccio`, `rol` (`main-dps`, `sub-dps`, `support`), `dps` (enter), `vistas`, `likes`, `created_at` (`DEFAULT CURRENT_TIMESTAMP`). **L'element no s'hi desa**: es calcula a la vista a partir del personatge 1. Les `vistas` s'incrementen en obrir la fitxa (una vegada per sessió/build). Els `likes` són persistents per usuari autenticat a `article_likes` (PK `article_id, usuari_id`, FKs CASCADE) i el comptador `articles.likes` es sincronitza en cada toggle.

Taula `article_personatge`: `article_id`, `personatge_id`, `posicio` (1..4). Clau primària `(article_id, posicio)` i clau única `(article_id, personatge_id)` per evitar personatges repetits. Les FK usen `CASCADE` en esborrar el build i `RESTRICT` en esborrar un personatge en ús.

`database/schema/backend_joan_diaz.sql` és l'esquema complet. `database/migrations/alter_backend_joan_diaz.sql` és la migració idempotent per a una BDD ja existent: afegeix columnes/taules, esborra els articles antics sense 4 personatges i després fa obligatòries `reaccio` i `rol`.

## Posada en marxa (local)

1. Arrenca Apache i MySQL (XAMPP).
2. Importa database/schema/backend_joan_diaz.sql a phpMyAdmin. Si ja tenies una BDD existent, importa les migracions de database/migrations/.
3. Revisa la connexió a BD a pp/Core/db_conn.php o, preferiblement, configura .env amb DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS.
4. Configura .env amb APP_URL i credencials OAuth si cal.
5. Registra un usuari des de /register. Per accedir a l'administració, posa dmin = 1 a aquest usuari a la BDD.
6. Obre /personatges amb un usuari admin i afegeix personatges. Les imatges es guarden a public/img/personatges/.
7. Obre / i crea builds amb "Nou build".

## Desplegament a cdmon

Consulta la guia completa a [docs/DESPLEGAMENT_CDMON.md](docs/DESPLEGAMENT_CDMON.md).

Resum ràpid:
- Pujar **tot el projecte** dins de /web/ (incloent endor/).
- El .htaccess de l'arrel reescriu a public/ i bloqueja directoris sensibles.
- Crear la BD al panell de cdmon i importar database/schema/backend_joan_diaz.cdmon.sql.
- Configurar .env al servidor amb APP_URL, credencials BD i OAuth.
- Actualitzar la callback OAuth a https://elteudomini.cat/oauth-callback.

## Seguretat i accessibilitat

- Sentències preparades a totes les consultes; `ATTR_EMULATE_PREPARES = false`, de manera que cada placeholder named és únic.
- `htmlspecialchars()` en tota la sortida; `alt` amb el nom del personatge i elements decoratius amb `alt=""` / `aria-hidden`.
- Enllaç «Skip to main content», `nav` amb `aria-label` diferents, `fieldset`/`legend`, `role="status"` per als missatges i Anells de focus visibles.
- Confirmació JavaScript abans d'esborrar; patró PRG després de cada escriptura.
- Totes les operacions d'edició d'un build porten `usuari_id` a la clàusula `WHERE`; el catàleg només el pot tocar un administrador.
