# Archons Posts — Builds de Genshin

**Autor:** Joan Diaz

## Descripció

Aplicació web per consultar i gestionar **builds de 4 personatges** de Genshin Impact. La portada mostra els builds amb banners i esdeveniments laterals, filtres, paginació i targetes amb la informació principal de cada build. L'aplicació inclou autenticació d'usuaris, inici de sessió social, protecció reCAPTCHA i un catàleg de personatges administrable des de la web.

## Funcionalitats

- **Portada:** llistat de builds amb banners i esdeveniments laterals, filtres funcionals i paginació. Els filtres s'actualitzen automàticament amb JavaScript (canvi en selectors i escriptura amb debounce als camps de text).
- **Filtres:** títol, autor, reacció, rol i ordre (`recent`, `recent_asc`, `alpha_asc`, `alpha_desc`). Els filtres es conserven en navegar per la paginació.
- **Targeta de build:** element deduït del personatge de la posició 1, 4 retrats amb el nom com a `alt`, rol, DPS compacte (`142000` → `142K`), reacció i autor. El títol enllaça amb la fitxa del build.
- **Fitxa del build:** mostra les dades de la targeta, els 4 personatges amb posició, element, arma i rareza, i la descripció del build.
- **CRUD de builds:** formulari per crear i editar builds amb títol, descripció, reacció obligatòria, rol, DPS enter i 4 personatges diferents. No es pot publicar si falta imatge, si un personatge no existeix o si es repeteix.
- **Accés:** els usuaris anònims veuen tots els builds en lectura. Els usuaris autenticats veuen tots els builds i només poden editar o esborrar els seus. La propietat es comprova també al backend i a SQL.
- **Autenticació:** registre, inici de sessió, tancament de sessió, recuperació de contrasenya, sessió amb caducitat i cookie «Recorda'm». Després de 3 fallades d'inici de sessió es demana reCAPTCHA v2 i el token es valida al servidor contra Google.
- **OAuth:** inici de sessió social amb GitHub i Discord mitjançant Hybridauth, configurat amb variables d'entorn.
- **Catàleg admin de personatges:** pantalla web a `/personatges` per afegir, editar i esborrar personatges; només accessible amb `admin = 1`. La imatge es pot indicar per ruta manual o pujar amb el selector de fitxers (PNG/WebP, màx. 2 MB, desada a `img/personatges/<id_externo>.<ext>`). Un personatge en ús no es pot esborrar.

## Base de dades

Base de dades: `backendjoandiaz`.

- `usuaris`: `id`, `usermail`, `username`, `password`, `admin`, `oauth_provider`, `oauth_uid`, `remember_token`, `reset_token`, `reset_expiry`.
- `personatges` (catàleg reutilitzable):

  | Camp | Tipus | Observacions |
  |---|---|---|
  | `id` | int AI | identificador intern |
  | `id_externo` | varchar(50), UNIQUE | slug amb guió baix, p. ex. `raiden_shogun` |
  | `nom` | varchar(100) | nom visible |
  | `imatge` | varchar(255), nullable | ruta relativa; sense imatge no es pot publicar |
  | `element` | ENUM | `anemo`, `cryo`, `dendro`, `electro`, `geo`, `hydro`, `pyro` |
  | `rareza` | tinyint unsigned | només el número (4, 5...) |
  | `arma` | ENUM | `Sword`, `Claymore`, `Polearm`, `Bow`, `Catalyst` |

- `articles` (build): `id`, `titol`, `cos`, `usuari_id` (FK a `usuaris`, `ON DELETE SET NULL`), `reaccio`, `rol` (`main-dps`, `sub-dps`, `support`), `dps` (enter), `created_at` (`DEFAULT CURRENT_TIMESTAMP`). L'element no s'emmagatzema: es dedueix del personatge de la posició 1.
- `article_personatge`: `article_id`, `personatge_id`, `posicio` (1..4). Clau primària `(article_id, posicio)` i clau única `(article_id, personatge_id)`. Les FK fan servir `CASCADE` en esborrar el build i `RESTRICT` en esborrar un personatge en ús.

Fitxers SQL:

- `database/backendjoandiaz.sql` — estructura de la base de dades, sense dades.
- `database/usuaris_demo.sql` — 3 usuaris de prova amb contrasenya `Passw0rd`.

## Estructura

El projecte fa servir una estructura organitzada amb front controller i router simple:

- `public/`: document root, `index.php`, `.htaccess`, CSS, JS i imatges.
- `app/`: nucli, controladors, models i llibreries.
- `resources/views/`: vistes PHP.
- `config/`: configuració de l'aplicació, la base de dades i OAuth.
- `database/`: els fitxers SQL, `data/` (CSV) i `scripts/` (importador opcional).
- `docs/`: documentació del projecte.

El router de `public/index.php`, juntament amb els `.htaccess`, centralitza les rutes, manté la compatibilitat amb URLs antigues i permet el desplegament en hosting compartit (com cdmon), on no es pot canviar el document root. El `.htaccess` de l'arrel envia les peticions cap a `public/` i bloqueja l'accés web a directoris sensibles.

## Desplegament local a XAMPP (pas a pas)

### 1. Descarregar el projecte des de GitHub

- Opció A (recomanada): descarregar el ZIP de GitHub i extreure **el contingut** directament dins de la carpeta arrel del document root d'XAMPP (`htdocs`).
- Opció B: si `htdocs` està buida, clonar-hi el projecte directament:

  ```bat
  git clone https://github.com/Joaandp13/Disseny-ProjBackend.git C:\xampp\htdocs
  ```

  Ajusta la ruta a la teva instal·lació d'XAMPP.

Ha de quedar `index.php`, `.htaccess`, `app/`, `config/`, `database/`, `public/`, `resources/` i `.env.example` directament dins de `htdocs`. Així l'aplicació s'obre amb `http://localhost/`.

### 2. Arrencar XAMPP

Obrir el panell de control d'XAMPP i prémer **Start** a **Apache** i **MySQL**. Comprovar que phpMyAdmin respon a `http://localhost/phpmyadmin`.

### 3. Crear la base de dades i importar l'esquema

1. A phpMyAdmin, anar a **Databases** → **Create database**.
2. Nom: `backendjoandiaz`. Collation: `utf8mb4_general_ci`. Prémer **Create**.
3. Seleccionar la base de dades `backendjoandiaz` a l'arbre de l'esquerra.
4. Prémer la pestanya **Import** → **Choose File** → seleccionar `database/backendjoandiaz.sql` → **Import**.

El fitxer crea les taules i no inclou dades. Executar-lo sobre una base de dades amb dades existents intentaria recrear les taules.

### 4. Importar els usuaris de prova

1. Amb `backendjoandiaz` seleccionada, anar de nou a **Import**.
2. Seleccionar `database/usuaris_demo.sql` i prémer **Import**.

Usuaris creats:

| Usuari | Correu | Contrasenya |
|---|---|---|
| `lyra_27` | `lyra27@example.com` | `Passw0rd` |
| `sol_84` | `sol84@example.com` | `Passw0rd` |
| `nyx_31` | `nyx31@example.com` | `Passw0rd` |

Els tres tenen `admin = 0`. Per provar el catàleg administratiu, canviar `admin` a `1` a la fila de l'usuari desitjat des de phpMyAdmin (taula `usuaris`).

### 5. Extreure les imatges

1. A `public/img/personatges/` hi ha un fitxer `genshin-impact-character-icons.zip`.
2. Extreure'n el contingut. Dins del ZIP hi ha la carpeta `genshin-impact/character-icons/` amb els PNG.
3. Copiar aquests PNG a `public/img/personatges/character-icons/`. Ha de quedar, per exemple:

   ```text
   public/img/personatges/character-icons/Albedo — Round icon — Genshin Impact.png
   ```

4. Copiar la mateixa carpeta `character-icons` també a `database/img/personatges/character-icons/`. L'script opcional `database/scripts/importar_personatges.php` llegeix les icones des d'aquesta ruta per omplir `personatges.imatge`.
5. El catàleg també es pot crear directament des de `/personatges` amb un usuari `admin = 1`. Les imatges pujades des del formulari admin es desaven com a PNG/WebP de fins a 2 MB a `img/personatges/`.

### 6. Configurar `.env`

Copiar `.env.example` a `.env` a l'arrel del projecte i ajustar com a mínim:

```env
APP_URL=http://localhost
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=backendjoandiaz
DB_USER=root
DB_PASS=
DB_CHARSET=utf8mb4
```

`APP_URL` s'escriu sense barra final. Les claus de GitHub/Discord i de reCAPTCHA es poden deixar buides al principi. Perquè el reCAPTCHA després de 3 fallades funcioni, cal omplir `RECAPTCHA_SITE_KEY` i `RECAPTCHA_SECRET_KEY` amb claus reals de Google.

### 7. Provar l'aplicació

1. Obrir `http://localhost/` al navegador.
2. Entrar amb `lyra_27` / `Passw0rd` o amb un altre usuari del fitxer de prova.
3. Revisar la portada i la fitxa d'un build. El selector d'ordre ofereix `Date` (recents i antics), `A-Z` i `Z-A`.
4. Si es fallen 3 vegades l'inici de sessió sense claus de reCAPTCHA configurades, el formulari demanarà el captcha. Tancar el navegador o iniciar una sessió nova, o configurar les claus reals a `.env`.

## Seguretat i accessibilitat

- Sentències preparades a totes les consultes; `ATTR_EMULATE_PREPARES = false`.
- `htmlspecialchars()` a tota la sortida; `alt` amb el nom del personatge i elements decoratius amb `alt=""` / `aria-hidden`.
- Enllaç «Skip to main content», navegació amb etiquetes accessibles, `fieldset`/`legend`, `role="status"` per als missatges i focus visible.
- Confirmació JavaScript abans d'esborrar; patró PRG després de cada escriptura.
- Les operacions d'edició i esborrat de builds comproven la propietat amb `usuari_id`; el catàleg de personatges només el pot gestionar un administrador.
