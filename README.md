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
- **Gestió d'usuaris (admin):** pantalla web a `/usuaris` amb el llistat d'usuaris (id, nom d'usuari, correu, OAuth, proveïdor i rol) i acció d'esborrar. Només accessible amb `admin = 1`. Un administrador no pot esborrar-se a si mateix ni esborrar altres administradors. En esborrar un usuari, les seves builds es conserven i l'autor passa a mostrar-se com a `Usuari eliminat`.

## Base de dades

Base de dades: `backend_joan_diaz`.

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

Fitxer SQL:

- `database/esquema_complet.sql` — estructura completa de la base de dades i creació dels 3 usuaris de prova amb contrasenya `Passw0rd`. `sol_84` és administrador (`admin = 1`).

## Estructura

El projecte fa servir una estructura organitzada amb front controller i router simple:

- `public/`: document root, `index.php`, `.htaccess`, CSS, JS i imatges.
- `app/`: nucli, controladors, models i llibreries.
- `resources/views/`: vistes PHP.
- `config/`: configuració de l'aplicació, la base de dades i OAuth.
- `database/`: el fitxer SQL, `data/` (CSV) i `scripts/` (importador opcional).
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

Ha de quedar `index.php`, `.htaccess`, `app/`, `config/`, `database/`, `public/`, `resources/` i `.env.example` directament dins de `htdocs`. Així l'aplicació s'obre amb `http://localhost/`. (opcional)

També funciona si descomprimixes la carpeta del projecte dins d'una subcarpeta qualsevol (per exemple `htdocs/NF1`): llavors obre `http://localhost/NF1/`. Els enllaços interns, el CSS i les imatges s'adapten sols al nom de la carpeta, així que no cal configurar cap ruta.

### 2. Arrencar XAMPP

Obrir el panell de control d'XAMPP i prémer **Start** a **Apache** i **MySQL**. Comprovar que phpMyAdmin respon a `http://localhost/phpmyadmin`.

### 3. Crear la base de dades i importar l'esquema

1. A phpMyAdmin, anar a **Databases** → **Create database**.
2. Nom: `backend_joan_diaz`. Collation: `utf8mb4_general_ci`. Prémer **Create**.
3. Seleccionar la base de dades `backend_joan_diaz` a l'arbre de l'esquerra.
4. Prémer la pestanya **Import** → **Choose File** → seleccionar `database/esquema_complet.sql` → **Import**.

El fitxer inclou `CREATE DATABASE IF NOT EXISTS \`backend_joan_diaz\`` amb collation `utf8mb4_general_ci`, així que també es pot importar directament des de la pestanya **SQL** sense crear la BD abans. En hosting compartit on no es permet `CREATE DATABASE`, crear la BD a mà (passos 1 i 2) i eliminar aquesta línia del fitxer abans d'importar.

El fitxer crea les taules i afegeix els 3 usuaris de prova. Executar-lo sobre una base de dades amb dades existents intentaria recrear les taules i repetir els usuaris.

### 4. Usuaris de prova

L'import del pas anterior ja ha creat aquests usuaris:

| Usuari | Correu | Contrasenya | Rol |
|---|---|---|---|
| `lyra_27` | `lyra27@example.com` | `Passw0rd` | Usuari |
| `sol_84` | `sol84@example.com` | `Passw0rd` | **Admin** (`admin = 1`) |
| `nyx_31` | `nyx31@example.com` | `Passw0rd` | Usuari |

Entrar amb `sol_84` / `Passw0rd` per accedir a `/personatges` i `/usuaris`. Els altres dos són usuaris normals.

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
DB_NAME=backend_joan_diaz
DB_USER=root
DB_PASS=
DB_CHARSET=utf8mb4
```

`APP_URL` s'escriu sense barra final. Les claus de GitHub/Discord i de reCAPTCHA es poden deixar buides al principi. Perquè el reCAPTCHA després de 3 fallades funcioni, cal omplir `RECAPTCHA_SITE_KEY` i `RECAPTCHA_SECRET_KEY` amb claus reals de Google.

El repositori no inclou `vendor/`. El funcionament bàsic (registre, login, builds i administració) va bé sense ell, però els botons d'inici de sessió amb GitHub i Discord fan servir Hybridauth: per utilitzar-los cal executar `composer install` a l'arrel del projecte i omplir les claus OAuth a `.env`. Si no s'instal·len les dependències, simplement no cal prémer aquests botons.

### 7. Provar l'aplicació

1. Obrir `http://localhost/` al navegador (o `http://localhost/<nom-de-la-carpeta>/` si has descomprimit el projecte dins d'una carpeta de `htdocs`).
2. Entrar amb `lyra_27` / `Passw0rd` o amb un altre usuari del fitxer de prova.
3. Revisar la portada i la fitxa d'un build. El selector d'ordre ofereix `Date` (recents i antics), `A-Z` i `Z-A`.
4. Si es fallen 3 vegades l'inici de sessió sense claus de reCAPTCHA configurades, el formulari demanarà el captcha. Tancar el navegador o iniciar una sessió nova, o configurar les claus reals a `.env`.

## Seguretat i accessibilitat

### Configuració del servidor (`.htaccess`)

- **`.htaccess` (arrel):** centralitza l'entrada de l'aplicació i evita l'exposició de fitxers interns.
  - Redirigeix les peticions cap a `public/` i serveix fitxers estàtics existents des de `public/`.
  - Bloqueja l'accés a fitxers sensibles: `.env` (i variants) i el directori `.git/`.
  - Bloqueja l'accés web a directoris interns del projecte: `app/`, `config/`, `database/`, `resources/`, `storage/`, `vendor/`, `docs/`, `routes/`, `accessible/` i `bootstrap/`.
  - Bloqueja fitxers de projecte a l'arrel: `composer.json`, `composer.lock`, `README.md` i `.gitignore`.
  - Si una petició no correspon a un fitxer estàtic de `public/`, la deriva al front controller `public/index.php`.
  - Inclou una protecció bàsica amb `<FilesMatch>` per denegar `.env`, `composer.*` i `.gitignore` quan `mod_rewrite` no està disponible.
- **`public/.htaccess`:** si el recurs demanat no existeix com a fitxer o directori, reescriu la petició a `public/index.php` (router frontal).

### Aplicació

- **Base de dades:** totes les consultes es fan amb sentències preparades PDO (`prepare`/`execute`) i `ATTR_EMULATE_PREPARES = false`.
- **Sortida HTML:** s'escapa la sortida amb `htmlspecialchars()`; les imatges tenen `alt` descriptiu i els elements decoratius fan servir `alt=""` / `aria-hidden`.
- **Contrasenyes:** s'emmagatzemen amb `password_hash()` i es verifiquen amb `password_verify()`.
- **Sessions:** cookie de sessió amb `httponly`, `SameSite=Lax` i `secure` quan la connexió és HTTPS; regeneració d'ID de sessió (`session_regenerate_id(true)`) en iniciar sessió; caducitat per inactivitat (40 minuts).
- **Recorda'm:** cookie opcional amb token aleatori opac; a la base de dades només es desa el hash del token.
- **reCAPTCHA:** després de 3 intents fallits d'inici de sessió es demana reCAPTCHA v2 i el token es valida al servidor.
- **Control d'accés:** comprovació d'usuari autenticat a les rutes protegides, comprovació d'administrador (`admin = 1`) per a `/personatges` i `/usuaris`, i comprovació de propietat (`usuari_id`) en editar/esborrar builds. Un administrador no pot esborrar-se a si mateix ni esborrar altres administradors.
- **Flux de formularis:** patró PRG després d'operacions d'escriptura i confirmació JavaScript abans d'esborrar.
- **Credencials:** claus i dades sensibles es configuren al fitxer `.env` (exclòs del control de versions).

### Accessibilitat

- Enllaç «Skip to main content», navegació amb etiquetes accessibles, `fieldset`/`legend`, missatges amb `role="status"`/`role="alert"` i indicadors de focus visible.
