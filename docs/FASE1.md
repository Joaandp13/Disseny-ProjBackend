# Fase 1 — Archons Posts (NF1 / DAW2)

Document de resum de tot el que s'ha implementat a la **Fase 1** del projecte.

## 1. Objectiu del projecte

Aplicació web PHP per gestionar i publicar **builds de Genshin Impact** (4 personatges per build), amb:

- portada pública amb llistat de builds,
- fitxa de detall,
- creació/edició/esborrat de builds propis,
- sistema d'autenticació d'usuaris,
- likes i vistes,
- catàleg administrable de personatges,
- login social OAuth (GitHub i Discord),
- preparació per desplegament en hosting compartit (cdmon) i reorganització de l'estructura del projecte.

## 2. Stack i tecnologies

- **Backend**: PHP 8.x (sense framework, router simple propi)
- **Base de dades**: MySQL/MariaDB (`backend_joan_diaz`)
- **Frontend**: HTML + Tailwind CDN + CSS propi (`public/css/accessibility.css`)
- **Dependències Composer**:
  - `hybridauth/hybridauth` (OAuth)
  - `vlucas/phpdotenv` (variables d'entorn)
  - PHPMailer (inclòs a `app/Libs/phpMailer`)
- **Servidor local**: XAMPP/Apache
- **Desplegament**: cdmon (hosting compartit, FTP, document root fix a `/web`)

## 3. Estructura del projecte

Reorganització feta per acostar-se a una estructura tipus Laravel (preparació per futura migració):

```text
/
├── app/
│   ├── Core/                  # auth, db, format, validació
│   ├── Http/Controllers/
│   │   ├── Admin/             # personatges (admin)
│   │   ├── Article/           # portada, build, formulari, likes, CRUD
│   │   ├── Auth/              # OAuth
│   │   └── Users/             # login, registre, recuperar, logout
│   ├── Libs/                  # PHPMailer
│   └── Models/                # article, personatge, users, mail
├── config/                    # db_config.php, hybridauth.php, mail_params.php
├── database/
│   ├── data/
│   ├── migrations/            # alter_*.sql
│   ├── schema/                # backend_joan_diaz.sql, *.cdmon.sql
│   └── scripts/               # importar_personatges.php
├── docs/                      # guies i documentació
├── public/                    # Document root
│   ├── .htaccess              # front controller
│   ├── index.php              # router simple
│   ├── css/
│   ├── img/
│   └── js/
├── resources/views/           # vistes PHP
│   ├── Admin/
│   ├── Article/
│   ├── Users/
│   ├── partials/
│   └── errors/
├── routes/                    # preparat per futura organització
├── storage/logs/
├── .env / .env.example
├── .htaccess                  # arrel: rewrite a public/ + bloqueig de sensibles (cdmon)
└── composer.json
```

## 4. Base de dades

Esquema principal: `database/schema/backend_joan_diaz.sql`

### Taules

#### `usuaris`
- `id`, `usermail`, `username`, `password`, `admin`
- `remember_token` (cookie "Recorda'm")
- `reset_token`, `reset_expiry` (recuperació contrasenya)
- Camps OAuth afegits per migració: `oauth_provider`, `oauth_uid` (segons `alter_oauth_joandiaz.sql`)

#### `personatges` (catàleg reutilitzable)
- `id` (intern), `id_externo` (slug únic, ex. `raiden_shogun`)
- `nom`, `imatge`, `element`, `rareza`, `arma`
- `element`: `anemo, cryo, dendro, electro, geo, hydro, pyro`
- `arma`: `Sword, Claymore, Polearm, Bow, Catalyst`
- `rareza`: només número (4, 5...)

#### `articles` (builds)
- `id`, `titol`, `cos`, `usuari_id`
- `reaccio` (obligatòria)
- `rol`: `main-dps`, `sub-dps`, `support`
- `dps` (enter)
- `vistas`, `likes`
- `created_at` (default `CURRENT_TIMESTAMP`)
- L'element **no** es desa: es dedueix del personatge de la posició 1.

#### `article_personatge` (relació build-personatges)
- `article_id`, `personatge_id`, `posicio` (1..4)
- PK `(article_id, posicio)`
- UNIQUE `(article_id, personatge_id)` (evita repetits)
- FK amb `CASCADE` al build i `RESTRICT` al personatge.

#### `article_likes`
- `article_id`, `usuari_id`
- PK `(article_id, usuari_id)`
- FKs amb `CASCADE`
- `articles.likes` es sincronitza en cada toggle.

## 5. Funcionalitats implementades

### 5.1 Autenticació i usuaris
- Registre, login, logout.
- Recuperació de contrasenya per correu (token + caducitat).
- Sessió amb caducitat (40 minuts) i cookie "Recorda'm".
- Protecció de propietat al backend: editar/esborrar només propietari.

### 5.2 OAuth social
- Integració amb **Hybridauth**.
- Proveïdors actius: **GitHub** i **Discord**.
- Flux:
  - `/oauth?provider=github|discord` inicia autenticació.
  - `/oauth-callback` rep el callback, crea/vincula usuari i inicia sessió.
- Configuració per `.env`:
  - `APP_URL`
  - `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET`
  - `DISCORD_CLIENT_ID`, `DISCORD_CLIENT_SECRET`


### 5.3 Portada / llistat de builds
- Llistat públic de builds.
- Filtres funcionals: títol, autor, reacció, rol, ordre (`likes`, `views`, `recent`).
- Paginació de 5 en 5 (segons disseny/pràctica; valor actual al controlador segons implementació).
- Els filtres es mantenen a la paginació.
- Actualització automàtica de filtres amb JS:
  - `select`: submit immediat en `change`.
  - inputs de text: submit amb debounce (500 ms).
  - en canviar filtres es torna a la pàgina 1.
- Usuari autenticat veu tots els builds i només pot editar/esborrar els seus.

### 5.4 Detall de build
- Ruta: `/build?id=...`
- Mostra dades del build, 4 personatges (posició, element, arma, raresa, imatge) i descripció.
- Incrementa vistes una vegada per sessió/build.
- Accions d'edició/esborrat només per al propietari.

### 5.5 CRUD de builds
- Crear/editar: `/build-form` (`?id=` per edició).
- Validacions:
  - exactament 4 personatges,
  - personatges diferents,
  - personatges existents amb imatge,
  - reacció obligatòria,
  - rol vàlid,
  - DPS enter.
- Esborrat amb confirmació i PRG.
- Comprovació de propietat a controlador i model/SQL.

### 5.6 Likes i vistes
- **Vistes**: increment únic per sessió/build en obrir la fitxa.
- **Likes**:
  - persistents per usuari autenticat a `article_likes`;
  - toggle via POST `/build-like`;
  - anònim redirigit a login en intentar fer like;
  - comptador `articles.likes` sincronitzat.

### 5.7 Administració de personatges
- Ruta: `/personatges` (només `admin=1`).
- Alta/edició/esborrat de personatges del catàleg.
- Imatge:
  - ruta manual o pujada per explorador;
  - només PNG/WebP, màx. 2 MB;
  - es desa a `public/img/personatges/<id_externo>.<ext>`;
  - si existeix, afegeix sufix `_1`, `_2`...
  - el fitxer pujat preval sobre la ruta escrita.
- No es pot esborrar un personatge en ús.

## 6. Rutes principals (router `public/index.php`)

| Mètode | Ruta | Funció |
|---|---|---|
| GET | `/` | Portada / llistat de builds |
| POST | `/` | Accions d'articles (ex. delete) |
| GET/POST | `/login` | Inici de sessió |
| GET/POST | `/register` | Registre |
| GET/POST | `/recuperar` | Recuperació contrasenya |
| GET | `/logout` | Tancar sessió |
| GET | `/build?id=` | Detall build |
| GET/POST | `/build-form` | Crear/editar build |
| POST | `/build-like` | Toggle like |
| GET/POST | `/personatges` | Admin catàleg personatges |
| GET | `/oauth?provider=` | Inici OAuth |
| GET | `/oauth-callback` | Callback OAuth |

També hi ha redirects de compatibilitat per rutes antigues `.php`.

## 7. Seguretat i bones pràctiques aplicades

- Consultes preparades PDO (`ATTR_EMULATE_PREPARES=false`).
- Escapament HTML amb `htmlspecialchars()` a les vistes.
- Comprovació de propietat al backend (no només UI).
- PRG després d'operacions d'escriptura.
- Validació de dades d'entrada (rols, ordre, IDs, imatges, camps obligatoris).
- `.htaccess` de cdmon bloqueja `.env`, `app/`, `config/`, `vendor/`, etc.
- `.env` per credencials/configuració sensible.

