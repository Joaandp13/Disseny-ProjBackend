# Checklist d'Autotest d'Accessibilitat Web

## 1. Protocol i Metodologia d'Execució de l'Autotest

Per dur a terme l'autotest d'accessibilitat i usabilitat de manera rigorosa, l'alumnat ha de seguir una seqüència de treball estructurada en tres etapes consecutives:

1. **Etapa d'Avaluació Automàtica Inicial**:
   * Executar eines d'anàlisi estàtica i dinàmica sobre l'aplicació web local (com les extensions WAVE, axe DevTools o Google Lighthouse).
   * Consultar la guia oficial de referència *How to Meet WCAG 2.2 (Quick Reference)* del W3C per aïllar els criteris de conformitat aplicables als nivells A i AA en les tecnologies HTML, CSS i JavaScript.

2. **Etapa d'Inspecció Manual i Verificació Heurística**:
   * Realitzar una navegació manual exhaustiva utilitzant exclusivament el teclat (tecla `Tab`, `Shift+Tab`, `Enter` i `Espai`).
   * Desactivar els fulls d'estil CSS per validar l'ordre del flux documental de l'HTML.
   * Verificar les combinacions de color i el contrast mitjançant eines de simulació de daltonisme (Adobe Color, COOLORS o connectors del navegador).

3. **Etapa de Documentació i Registre de Correccions (Backlog)**:
   * Registrar cada inconformitat detectada a la taula del backlog al final d'aquest document.
   * Refactoritzar el codi font HTML/CSS/JS per resoldre els bloquejos detectats.

---

## 2. Bloc 1: Estructura i Semàntica HTML (Principis Robust i Perceptible)

L'ús d'un HTML semàntic adequat permet que els agents d'usuari i les tecnologies d'assistència (com els lectors de pantalla) interpretin fidelment l'estructura i el significat del document. La WCAG estableix que l'estructura i les relacions del contingut hand de poder ser determinades per programari.

Abans d'emplenar la taula de verificació, reviseu que el document utilitzi l'estructura jeràrquica correcta. Si s'utilitzen múltiples seccions de navegació, és obligatori diferenciar-les mitjançant atributs `aria-label`.

| Estat de Verificació | Criteri i Element d'Avaluació | Mètode de Comprovació i Eines | Observacions i Acció Correctora |
| :--- | :--- | :--- | :--- |
| **Pendent / OK / Corregit** | **Punts de referència semàntics (Landmarks)**<br>Ús d'elements `<header>`, `<nav>`, `<main>`, `<aside>` i `<footer>`. | Inspecció del codi font HTML. Verificar que `<main>` sigui únic i contingui el contingut principal. | Si hi ha més d'un `<nav>`, afegir `aria-label="Navegació principal"` i `aria-label="Peu de pàgina"`. |
| **Pendent / OK / Corregit** | **Jerarquia d'encapçalaments (`<h1>` a `<h6>`)**<br>Estructura de titulars coherent sense salts de nivell. | Anàlisi d'estructura d'encapçalaments amb WAVE o l'extensió HeadingsMap. | Assegurar un únic `<h1>` per pàgina i que cap `<h3>` aparegui immediatament després d'un `<h1>`. |
| **Pendent / OK / Corregit** | **Distinció semàntica entre botons i enllaços**<br>Utilització de `<button>` per accions i `<a>` per navegació. | Cerca al codi de `<div onclick>` o `<a href="#">`. | Substituir els elements no semàntics per `<button>`. Si s'utilitzen contenidors personalitzats, incorporar `role="button"`. |
| **Pendent / OK / Corregit** | **Atributs ARIA i estats d'interfície bàsics**<br>Presència de `aria-expanded` en elements desplegables. | Revisió del DOM interactiu al navegador. | Comprovar que elements com menús hamburguesa actualitzin dinàmicament `aria-expanded="true"` o `"false"`. |

---

## 3. Bloc 2: Percepció Visual, Color i Adaptabilitat (Principi Perceptible)

Les discapacitats visuals engloben des de la visió reduïda fins a la ceguesa total i el daltonisme (que afecta aproximadament un 8% dels homes a nivell mundial). La informació visual ha de ser distingible i adaptable a les necessitats de configuració de l'usuari.

Quan dissenyeu o avalueu la interfície visual, cal assegurar-se que el text i les imatges tinguin una alternativa accessible i que el contrast de color compleixi amb els requeriments mínims.

| Estat de Verificació | Criteri i Element d'Avaluació | Mètode de Comprovació i Eines | Observacions i Acció Correctora |
| :--- | :--- | :--- | :--- |
| **Pendent / OK / Corregit** | **Alternatives de text en imatges (`alt`)**<br>Descripció textual de contingut no textual. | Comprovar que les imatges informatives tinguin atribut `alt` descriptiu i les decoratives `alt=""`. | Eliminar la inclusió d'imatges informatives exclusivament mitjançant la propietat CSS `background-image`. |
| **Pendent / OK / Corregit** | **Ràtio de contrast de color (Nivell AA)**<br>Contrast mínim de 4.5:1 per a text normal i 3:1 per a text gran. | Anàlisi de combinacions de color amb Adobe Color, COOLORS o Color Contrast Analyzer. | Modificar les tonalitats de primer pla o fons en aquelles combinacions classificades com a *Poor* o no conformes. |
| **Pendent / OK / Corregit** | **Independència del color**<br>No transmetre informació o estat només mitjançant el color. | Simular visió monocromàtica o daltonisme (protanopia, deuteranopia). | Afegir icones, text explicatiu o patrons visuals a més dels canvis de color en missatges d'èxit o error. |
| **Pendent / OK / Corregit** | **Redimensionament de text i Zoom**<br>Ús d'unitats relatives (`rem`, `em`) en lloc d'absolutes (`px`). | Ampliar el zoom del navegador fins al 200%. | Verificar que el text no s'encavalcui ni s'hagi de fer *scroll* horitzontal no desitjat. |

---

## 4. Bloc 3: Navegabilitat, Teclat i Control de Focus (Principi Utilitzable)

Tots els components interactius d'una interfície han de ser operables per usuaris amb discapacitat motriu o que utilitzen dispositius alternatius (com trackballs, punters de cap o navegació per teclat estàndard).

Un dels errors més greus d'accessibilitat és eliminar l'indicador de focus visual per raons estètiques sense proporcionar un ormeig alternatiu.

| Estat de Verificació | Criteri i Element d'Avaluació | Mètode de Comprovació i Eines | Observacions i Acció Correctora |
| :--- | :--- | :--- | :--- |
| **Pendent / OK / Corregit** | **Accés complet per teclat**<br>Tots els elements interactius reben el focus amb la tecla `Tab`. | Navegar per tota la pàgina fent servir només el teclat sense utilitzar el ratolí. | Assegurar-se que no hi ha trampes de focus (*keyboard traps*) on l'usuari quedi bloquejat dins un component. |
| **Pendent / OK / Corregit** | **Focus visual clar i perceptible**<br>L'element actiu ressalta clarament a la pantalla. | Inspeccionar l'estat `:focus` en CSS. | Prohibit l'ús de `outline: none` o `outline: 0` sense substituir-ho per un estil de focus clar (`outline: 2px solid...`). |
| **Pendent / OK / Corregit** | **Enllaç de drecera d'avançada (*Skip to main content*)**<br>Permet saltar els blocs repetitius de navegació. | Prem la tecla `Tab` al carregar la pàgina. | Verificar que aparegui un enllaç visible al rebre el focus que apunti directament a l'element `<main id="main">`. |
| **Pendent / OK / Corregit** | **Ordre lògic de navegació**<br>El recorregut del focus segueix l'ordre visual i de lectura. | Revisar l'ordre de tabulació al llarg del document. | Eliminar valors positius de `tabindex` (`tabindex="1"`), utilitzant només `tabindex="0"` o `tabindex="-1"`. |

---

## 5. Bloc 4: Formularis, Estats de la Interfície i Gestió d'Errors (Principi Entenedor i UX Modern)

La gestió de formularis i la comunicació de l'estat del sistema són punts crítics on la usabilitat i l'accessibilitat s'intersequen. Un producte digital accessible ha de dissenyar de forma conscient tots els estats de la interfície (inicial, buit, càrrega i error) per generar confiança en l'usuari.

Els formularis han de reduir la càrrega cognitiva dividint-se en seccions lògiques i proporcionant feedback immediat i comprensible.

| Estat de Verificació | Criteri i Element d'Avaluació | Mètode de Comprovació i Eines | Observacions i Acció Correctora |
| :--- | :--- | :--- | :--- |
| **Pendent / OK / Corregit** | **Associació explícita d'etiquetes (`<label>`)**<br>Vincular cada camp d'entrada amb la seva etiqueta. | Revisar que l'atribut `for` del `<label>` coincideixi exactament amb l' `id` del camp `<input>`. | No confiar en l'atribut `placeholder` com a única etiqueta del camp. |
| **Pendent / OK / Corregit** | **Gestió d'errors útil i accessible**<br>Informar d'on és l'error, en què consisteix i com resoldre'l. | Intentar enviar el formulari amb dades incorrectes o buides. | Evitar canviar només el color del fons o la vora a roig. Afegir text d'ajuda i regions dinàmiques `aria-live="assertive"`. |
| **Pendent / OK / Corregit** | **Feedback de càrrega i estat del sistema**<br>Elecció de *spinner*, *skeleton* o barra de progrés segons el context. | Simular latència de xarxa en les peticions asíncrones (DevTools). | Utilitzar *skeletons* de càrrega per a continguts estructurats i *spinners* o barres per a accions puntuals, evitant pantalles en blanc. |
| **Pendent / OK / Corregit** | **Estructuració i Autocompletat**<br>Agrupació de camps i facilitat d'emplenament. | Revisar l'ús de `<fieldset>`, `<legend>` i l'atribut `autocomplete`. | Incorporar `autocomplete` en camps estàndard (correu, nom, adreça) per permetre l'emplenament automàtic del navegador. |

---

## 6. Backlog de Correccions Tècniques i Millores d'Accessibilitat

Tot seguit s'inclou la plantilla on l'estudiant ha de registrar de forma sistemàtica les deficiències trobades durant el procés d'autotest, indicant la seva gravetat i la solució tècnica aplicada en el codi font.

| ID Incidència | Criteri WCAG / Bloc | Descripció de la Barrera Detectada | Nivell de Gravetat (Bloquejant / Alta / Mitjana) | Solució Tècnica Aplicada en Codi | Estat Final |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **INC-01** | *Exemple: Bloc 3 - Focus* | *El menú de navegació no mostrava cap vora ni indicador en rebre el focus per teclat.* | *Bloquejant* | *S'ha afegit `:focus-visible { outline: 3px solid #0056b3; outline-offset: 2px; }` al CSS.* | **Corregit** |
| **INC-02** | *Exemple: Bloc 4 - Formularis* | *El missatge d'error de correu invàlid només canviava el color de la caixa a vermell.* | *Alta* | *S'ha afegit un paràgraf d'error amb `id="email-error"` i l'atribut `aria-live="polite"`.* | **Corregit** |
| **INC-03** | Bloc 3 - Enllaç de drecera (WCAG 2.4.1) | No hi havia enllaç *Skip to main content* ni `id="main"` a cap pàgina; l'usuari de teclat havia de recórrer tota la capçalera. | Bloquejant | S'ha afegit `<a href="#main" class="skip-link">Skip to main content</a>` com a primer element de `<body>` a `accessible/index.html` i `accessible/login.html`, amb `id="main"` als `<main>` i els estils `.skip-link` a `accessible/accessibility.css`. | **Corregit** |
| **INC-04** | Bloc 1 - Jerarquia d'encapçalaments (WCAG 1.3.1 / 2.4.6) | `index.html` no tenia cap `<h1>` i `login.html` mostrava un `<h2>` abans del `<h1>`. | Alta | S'ha afegit `<h1 class="sr-only">Archons Posts — builds database</h1>` dins de `<main>` a `accessible/index.html` (amb `sr-only` per no ocupar cel·la de la grid) i s'ha convertit el `<h2>` "Welcome back, Traveler" en `<p>` a `accessible/login.html`. | **Corregit** |
| **INC-05** | Bloc 3 - Focus visual (WCAG 2.4.7 / 1.4.11) | Cinc camps tenien `outline-none` sense substitut i els camps de login feien servir `focus:ring-gold/50`, per sota del 3:1 requerit per a indicadors de focus. | Bloquejant | S'han eliminat els `outline-none` sense alternativa i s'ha afegit `:focus-visible { outline: 2px solid #EBB74A; outline-offset: 2px; }` més `.focus-dark:focus-visible` (per a fons clar) a `accessibility.css`; les pastilles del buscador fan servir `focus-within:ring-2 focus-within:ring-gold focus-within:ring-offset-2 focus-within:ring-offset-bg`. | **Corregit** |
| **INC-06** | Bloc 1 / Bloc 3 - Botons i enllaços (WCAG 2.1.1 / 4.1.2) | "Newsletter" era un `<a>` sense `href` (no enfocable) i el formulari de cerca no tenia cap botó d'enviament, només un SVG decoratiu. | Alta | S'ha afegit `href="newsletter.html"` a l'enllaç i un `<button type="submit" aria-label="Search builds">` amb la lupa a dins, amb `focus-dark` per al seu estat de focus. Els altres SVGs de lupa s'han marcat `aria-hidden="true" focusable="false"`. | **Corregit** |
| **INC-07** | Bloc 1 - Punts de referència (WCAG 1.3.1) | `login.html` no tenia `<header>` ni `<main>`; hi havia dos `<nav>`/`aside` sense etiquetar i el formulari sense nom accessible. | Mitjana | S'han afegit `<header>` i `<main id="main">` a `accessible/login.html`, `aria-label` als dos `<nav>` i als `<aside>` de `accessible/index.html`, `aria-labelledby="login-title"` al formulari de login i `aria-label="Search builds"` al de cerca. | **Corregit** |
| **INC-08** | Bloc 3 - Ordre lògic de navegació (WCAG 1.3.2 / 2.4.3) | Les classes `order-1`, `order-2` i `order-3` feien que l'ordre visual en mòbil no coincidís amb l'ordre de lectura del DOM. | Alta | S'han eliminat les classes `order-*` de les tres columnes de `accessible/index.html`. Ara l'ordre visual i del focus és el mateix a tots els breakpoints: banners → resultats → esdeveniments. | **Corregit** |
| **INC-09** | Bloc 2 - Ràtio de contrast (WCAG 1.4.3) | Els placeholders i `<select>` usaven `#6B6F85` sobre `bg-pill #D3D4DA` (~3,4:1) i el text `text-muted` del costat esquerre del login caia sobre el degradat `to-amber #8A5B25` (~2,7:1). | Alta | S'han canviat els colors a `#3b4166` (placeholders, ~6,6:1) i `#2a2e4a` (selects i valors, ~9:1); el degradat s'ha fosquejat a `to-[#5e3d18]` i el text de benvinguda és `text-white` (>9:1). | **Corregit** |
| **INC-10** | Bloc 2 - Independència del color (WCAG 1.4.1) | Els enllaços dins de paràgrafs ("Forgot password?", "Create an account", peu de pàgina) es distingien només pel color gold, amb un contrast d'aproximadament 1,2:1 respecte al text `muted`. | Mitjana | S'ha afegit `underline underline-offset-2` de forma permanent a aquests enllaços a `accessible/login.html` i s'ha mantingut `hover:underline` als enllaços de navegació. | **Corregit** |
| **INC-11** | Bloc 2 - Alternatives de text (WCAG 1.4.5 / 1.1.1) | Imatges informatives amb `alt` gens descriptiu (`Banner 1`, `Evento 1`) i imatges decoratives (Paimon, xarxes socials) sense `aria-hidden`. | Mitjana | S'han substituït per alts contextuals (`Current banner 1 of 3`, `Active event 1 of 3`) amb un `TODO` per a les descripcions definitives; s'ha afegit `alt="" aria-hidden="true"` a les imatges decoratives i s'ha marcat el fragment català del peu amb `lang="ca"`. | **Corregit** |
| **INC-12** | Bloc 4 - Formularis i estats (WCAG 1.3.5 / 3.3.1 / 4.1.3) | Els camps de login no tenien `autocomplete`, no hi havia regions per a missatges d'error i el botó de mostrar contrasenya no exposava el seu estat. | Alta | S'han afegit `autocomplete="username"` i `autocomplete="current-password"`, `<fieldset>` + `<legend class="sr-only">`, paràgrafs `aria-live="assertive" aria-atomic="true"` enllaçats amb `aria-describedby`, `aria-invalid="false"` inicial i `aria-pressed="false" aria-controls="pass"` al botó de la contrasenya (amb `TODO` per actualitzar-ho quan es implementi el JS). | **Corregit** |
| **INC-13** | Bloc 3 - Accés a les dades (WCAG 2.1.1) | Les files de la taula de resultats no eren enfocables: amb el teclat no es podia accedir a cap resultat ni se'n coneixia el contingut. | Alta | S'ha afegit `tabindex="0"` a les 9 files del `<tbody>` de `accessible/index.html` i un estil `tbody tr:focus-visible { outline: 2px solid #EBB74A; outline-offset: -2px; background-color: #323A6E !important; }` a `accessibility.css`. Cada fila és ara una parada de Tab i el lector de pantalla n'anuncia les cel·les. | **Corregit** |
| **INC-14** | Bloc 2 - Adaptabilitat (WCAG 1.4.10 / 2.3.3) | Medides fixes en `px` i animacions sense respectar la preferència de moviment reduït podien dificultar el zoom al 200 %. | Mitjana | S'ha afegit la regla `@media (prefers-reduced-motion: reduce)` a `accessibility.css` per reduir transicions i animacions; s'ha verificat que el `min-w-[700px]` de la taula manté el scroll dins del seu contenidor `overflow-x-auto` i que les etiquetes continuen sent `rem` via Tailwind. | **Corregit** |

---

## 7. Referències Tècniques i Recursos de Consulta

Per ampliar informació o resoldre dubtes específics de codificació durant el procés de millora, es recomana consultar les següents fonts de referència:

* **W3C Web Accessibility Initiative (WAI)**: Guia de referència ràpida *How to Meet WCAG 2.2*.
* **Traducció oficial de la normativa WCAG**: Directrius i criteris de conformitat en català del Consorci W3C.
* **WebAIM (Web Accessibility in Mind)**: Eines d'avaluació de contrast i navegació per teclat.
