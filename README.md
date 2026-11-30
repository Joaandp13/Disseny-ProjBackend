# Archons Posts — Builds de Genshin

**Autor:** Joan Diaz

## Descripció

Aplicació web per consultar i gestionar **builds de 4 personatges** de Genshin Impact. La portada mostra els builds amb banners i esdeveniments laterals, filtres, paginació i targetes amb la informació principal de cada build. L'aplicació inclou autenticació d'usuaris, OAuth social, likes/vistes persistents i un catàleg de personatges administrable.

## Funcionalitats

- **Portada:** llistat de builds amb banners i esdeveniments laterals, filtres funcionals i paginació. Els filtres s'actualitzen automàticament amb JavaScript (canvi en selectors i escriptura amb debounce als camps de text).
- **Filtres:** títol, autor, reacció, rol i ordre (`likes`, `views`, `recent`). Els filtres es conserven en navegar per la paginació.
- **Targeta de build:** element deduït del personatge de la posició 1, 4 retrats amb el nom com a `alt`, rol, DPS compacte (`142000` → `142K`), reacció, autor, vistes i likes. El títol enllaça a la fitxa del build.
- **Fitxa del build:** mostra totes les dades de la targeta, els 4 personatges amb posició/element/arma/raresa i la descripció. Les vistes s'incrementen una vegada per sessió/build en obrir la fitxa.
- **Likes:** persistents per usuari autenticat a la taula `article_likes`; el comptador `articles.likes` es sincronitza en cada toggle. Els usuaris anònims són redirigits al login en intentar fer like.
- **CRUD de builds:** formulari per crear i editar builds amb títol, descripció, reacció obligatòria, rol, DPS enter i 4 personatges diferents. No es pot publicar si falta imatge, si un personatge no existeix o si es repeteix.
- **Accés:** els usuaris anònims veuen tots els builds en lectura. Els usuaris autenticats veuen tots els builds i només poden editar/esborrar els seus propis. La propietat es comprova també al backend/SQL.
- **Autenticació:** registre, login, logout, recuperació de contrasenya, sessió amb caducitat i cookie «Recorda'm».
- **OAuth:** inici de sessió social amb GitHub i Discord mitjançant Hybridauth, amb configuració per variables d'entorn.
- **Catàleg admin de personatges:** pantalla web per afegir/editar/esborrar personatges; només accessible amb `admin = 1`. La imatge es pot indicar per ruta manual o pujar amb selector de fitxers (PNG/WebP, màx. 2 MB, desada a `public/img/personatges/<id_externo>.<ext>`). Un personatge en ús no es pot esborrar.

## Base de dades

Taula `usuaris`: `id`, `usermail`, `username`, `password`, `admin`, `remember_token`, `reset_token`, `reset_expiry`, i camps OAuth (`oauth_provider`, `oauth_uid`) segons migració.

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

Taula `articles` (build): `id`, `titol`, `cos`, `usuari_id` (FK a `usuaris`, `ON DELETE SET NULL`), `reaccio`, `rol` (`main-dps`, `sub-dps`, `support`), `dps` (enter), `vistas`, `likes`, `created_at` (`DEFAULT CURRENT_TIMESTAMP`). L'element no s'emmagatzema: es dedueix del personatge de la posició 1.

Taula `article_personatge`: `article_id`, `personatge_id`, `posicio` (1..4). Clau primària `(article_id, posicio)` i clau única `(article_id, personatge_id)`. Les FK usen `CASCADE` en esborrar el build i `RESTRICT` en esborrar un personatge en ús.

Taula `article_likes`: `article_id`, `usuari_id`, clau primària `(article_id, usuari_id)` i FKs amb `CASCADE`.

## Estructura

El projecte utilitza una estructura organitzada amb front controller i router simple:

- `public/`: document root, `index.php`, `.htaccess`, CSS, JS i imatges.
- `app/`: nucli, controladors, models i llibreries.
- `resources/views/`: vistes PHP.
- `config/`: configuració d'aplicació, BD i OAuth.
- `database/`: esquemes, migracions, scripts i dades.
- `docs/`: documentació del projecte.

S'ha afegit un **router simple** (`public/index.php`) amb `.htaccess` per centralitzar les rutes, mantenir compatibilitat amb URLs antigues i permetre el desplegament en hosting compartit (com cdmon), on no es pot canviar el document root. A l'arrel s'inclou un `.htaccess` que redirigeix les peticions cap a `public/` i bloqueja l'accés web a directoris sensibles.

## Setup

- Cal extreure el ZIP de les imatges dels personatges a la carpeta `public/img/personatges/` (per exemple, el contingut de `genshin-impact-character-icons.zip` dins d'aquesta carpeta), de manera que les rutes d'imatge dels personatges quedin disponibles per l'aplicació.

## Seguretat i accessibilitat

- Sentències preparades a totes les consultes; `ATTR_EMULATE_PREPARES = false`.
- `htmlspecialchars()` en tota la sortida; `alt` amb el nom del personatge i elements decoratius amb `alt=""` / `aria-hidden`.
- Enllaç «Skip to main content», navegació amb etiquetes accessibles, `fieldset`/`legend`, `role="status"` per als missatges i focus visible.
- Confirmació JavaScript abans d'esborrar; patró PRG després de cada escriptura.
- Les operacions d'edició/esborrat de builds comproven la propietat amb `usuari_id`; el catàleg de personatges només el pot gestionar un administrador.