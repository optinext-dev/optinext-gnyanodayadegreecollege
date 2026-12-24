<?php
declare(strict_types=1);

ini_set('display_errors', '0');

$config = [
    'username' => 'gnyanodayadegreecollege',
    'password' => 'gnyanodayadegreecollege',
];

$dbConfig = [
    'host' => 'localhost',
    'name' => 'u313913229_degree_gallery',
    'username' => 'u313913229_degree_admin',
    'password' => '#Zpbk*85;Bo',
];
header('X-Content-Type-Options: nosniff');

switch ($_GET['asset'] ?? '') {
    case 'css':
        header('Content-Type: text/css; charset=utf-8');
        echo <<<'DEGREE_CSS'

:root {
    color-scheme: light;
    --ink: #1f1830;
    --muted: #6b6278;
    --line: #e6dff0;
    --paper: #ffffff;
    --background: #f6f3fa;
    --accent: #6836a2;
    --accent-dark: #54278a;
    --deep: #1e1331;
    --soft: #f0e6fb;
    --danger: #a12747;
    --radius: .75rem;
    --shadow: 0 4px 18px rgba(50, 25, 71, .07);
    font: 16px/1.5 "Segoe UI", system-ui, -apple-system, sans-serif;
}

* { box-sizing: border-box; }
[hidden] { display: none !important; }
html { -webkit-text-size-adjust: 100%; }
body { margin: 0; background: var(--background); color: var(--ink); }
h1, h2, p { margin: 0; }
h1 { font-size: clamp(1.5rem, 4vw, 2.2rem); line-height: 1.15; letter-spacing: -.03em; }
h2 { font-size: 1.15rem; line-height: 1.25; letter-spacing: -.015em; }
a { color: var(--accent); }
img { max-width: 100%; }
form { min-width: 0; margin: 0; }
details summary { cursor: pointer; font-weight: 650; }
:focus-visible { outline: 3px solid #a75eee; outline-offset: 2px; }

button,
.button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 44px;
    padding: .5rem 1rem;
    border: 1px solid var(--line);
    border-radius: var(--radius);
    background: #fff;
    color: var(--ink);
    font: inherit;
    font-weight: 600;
    text-align: center;
    text-decoration: none;
    cursor: pointer;
    transition: background .15s, border-color .15s;
}
button:hover,
.button:hover { background: var(--soft); }
button.primary { background: var(--accent); border-color: var(--accent); color: #fff; }
button.primary:hover { background: var(--accent-dark); }
button.danger { color: var(--danger); background: #fff6f8; border-color: #f0d5dd; }
button.danger:hover { background: #f9e3ea; }
summary.button { list-style: none; }
summary.button::-webkit-details-marker { display: none; }

label { display: block; margin: .75rem 0; font-size: .9rem; font-weight: 650; }
input, textarea, select {
    display: block;
    width: 100%;
    min-width: 0;
    min-height: 44px;
    margin-top: .3rem;
    padding: .55rem .7rem;
    border: 1px solid #d7cbdf;
    border-radius: .6rem;
    background: #fff;
    color: var(--ink);
    font: inherit;
    font-size: 1rem;
}
input:focus, textarea:focus, select:focus { border-color: var(--accent); }
input[type=file] { padding: .45rem; font-size: .85rem; background: #faf7fd; }
textarea { resize: vertical; }

.alert, .notice { margin: 0 0 1rem; padding: .8rem 1rem; border-radius: var(--radius); overflow-wrap: anywhere; }
.alert  { background: #fce8ee; color: #802544; }
.notice { background: #e4f4ea; color: #235d42; }

.login-screen {
    min-height: 100svh;
    display: grid;
    place-items: center;
    padding: 1rem;
    background:
        radial-gradient(ellipse at 76% 20%, #7846a2 0, transparent 45%),
        linear-gradient(135deg, #1d132d, #3d205b);
}
.login-card {
    width: min(100%, 420px);
    padding: clamp(1.4rem, 5vw, 2.4rem);
    border-radius: 1.2rem;
    background: #fff;
    box-shadow: 0 24px 80px rgba(17, 9, 33, .5);
}
.login-card h1 { margin: 1.4rem 0 .8rem; font-size: 1.8rem; }
.login-card .primary { width: 100%; margin: .8rem 0 1.1rem; }
.back-link { display: inline-block; font-size: .9rem; }

.password-field { position: relative; }
.password-field label { margin-bottom: 0; }
.password-field input { padding-right: 3.2rem; }
.password-toggle {
    position: absolute;
    right: 0;
    bottom: 0;
    width: 3rem;
    min-height: 44px;
    padding: 0;
    border: 0;
    background: transparent;
    color: var(--accent);
}
.password-toggle:hover { background: transparent; }
.password-toggle svg { width: 20px; height: 20px; }
.password-toggle .eye-on {
    display: none;
}

.password-toggle .eye-off {
    display: block;
}

.password-toggle[aria-pressed="true"] .eye-on {
    display: block;
}

.password-toggle[aria-pressed="true"] .eye-off {
    display: none;
}

.field-error {
    display: block;
    color: #dc2626;
    font-size: 13px;
    font-weight: 500;
    margin-top: 5px;
}

.field-error:empty {
    display: none;
}

input.input-error {
    border: 1px solid #dc2626;
    background: #fff5f5;
}

input.input-error:focus {
    outline: 2px solid #fecaca;
    border-color: #dc2626;
}

.brand { display: flex; align-items: center; gap: .75rem; color: inherit; font-weight: 750; text-decoration: none; }
.brand-mark {
    flex: 0 0 2.5rem;
    display: grid;
    place-items: center;
    width: 2.5rem;
    height: 2.5rem;
    border-radius: .75rem;
    background: #e6c8ff;
    color: #2f1641;
    font: 700 1.5rem Georgia, serif;
}
.brand small { display: block; font-size: .75rem; font-weight: 450; opacity: .75; }

.dashboard { display: grid; grid-template-columns: 240px minmax(0, 1fr); min-height: 100svh; }

.sidebar {
    position: sticky;
    top: 0;
    height: 100svh;
    overflow-y: auto;
    padding: 1.4rem 1rem;
    background: var(--deep);
    color: #f0e8f8;
}
.sidebar .brand { margin: 0 .4rem 1.5rem; }
.sidebar nav { display: grid; gap: .2rem; }
.sidebar nav a,
.sidebar nav button {
    display: flex;
    align-items: center;
    justify-content: flex-start;
    width: 100%;
    min-height: 44px;
    padding: .6rem .75rem;
    border: 0;
    border-radius: .6rem;
    background: transparent;
    color: inherit;
    font-weight: 570;
    text-align: left;
    text-decoration: none;
}
.sidebar nav a:hover,
.sidebar nav button:hover { background: #3a2250; }
.sidebar nav a[aria-current] { background: #4a2c63; box-shadow: inset 3px 0 0 #c99bf0; }
.sidebar nav button.signout { margin-top: .6rem; color: #f7c5d3; }
.nav-toggle { display: none; }

.workspace { width: min(100%, 1400px); min-width: 0; margin-inline: auto; padding: clamp(1rem, 3vw, 2.4rem); }
.masthead { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .75rem; margin-bottom: 1.25rem; }
.eyebrow { margin-bottom: .2rem; color: var(--muted); font-size: .8rem; font-weight: 650; }
.live-badge {
    padding: .35rem .8rem;
    border-radius: 999px;
    background: #e0f4e8;
    color: #1f5d40;
    font-size: .8rem;
    font-weight: 700;
}

.card {
    min-width: 0;
    padding: clamp(.9rem, 2vw, 1.25rem);
    border: 1px solid var(--line);
    border-radius: 1rem;
    background: var(--paper);
    box-shadow: var(--shadow);
}

.gallery-layout { display: grid; grid-template-columns: 260px minmax(0, 1fr); align-items: start; gap: 1rem; }

.album-list { max-height: calc(100svh - 8rem); overflow-y: auto; position: sticky; top: 1rem; }
.album-list h2,
.album-content > h2 { margin-bottom: .75rem; }
.album-content > h2 { font-size: clamp(1.25rem, 3vw, 1.8rem); overflow-wrap: anywhere; }

.album-link {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: .5rem;
    min-height: 44px;
    padding: .5rem .65rem;
    border-radius: .6rem;
    color: var(--ink);
    font-size: .92rem;
    text-decoration: none;
    overflow-wrap: anywhere;
}
.album-link:hover { background: #f7f1fc; }
.album-link[aria-current] { background: var(--soft); box-shadow: inset 3px 0 0 var(--accent); font-weight: 650; }

.album-link > span:first-child {
    min-width: 0;
}

.album-link > .count {
    display: inline-grid;
    place-items: center;
    flex: 0 0 auto;
    min-width: 1.85rem;
    height: 1.85rem;
    padding: 0 .4rem;
    border-radius: 999px;
    background: #ebe6f2;
    color: #553a6b;
    font-size: .78rem;
    font-weight: 700;
    line-height: 1;
    white-space: nowrap;
    overflow-wrap: normal;
    word-break: normal;
}

.add-photo { margin-bottom: 1rem; }
.add-photo > summary { background: var(--accent); border-color: var(--accent); color: #fff; }
.add-photo > summary:hover { background: var(--accent-dark); }
.add-photo > form { margin-top: .75rem; padding: .9rem; border-radius: var(--radius); background: #f7efff; }
.add-photo .primary { width: 100%; }

.photo-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1rem; }

.photo {
    display: flex;
    flex-direction: column;
    min-width: 0;
    overflow: hidden;
    border: 1px solid var(--line);
    border-radius: var(--radius);
    background: #fff;
    transition: border-color .15s, box-shadow .15s;
}
.photo:hover { border-color: #d3c0e6; box-shadow: var(--shadow); }

.photo-media { position: relative; overflow: hidden; background: var(--soft); }
.photo-media img {
    display: block;
    width: 100%;
    aspect-ratio: 4 / 3;
    object-fit: cover;
    transition: transform .25s;
}
.photo:hover .photo-media img { transform: scale(1.03); }
.photo-number {
    position: absolute;
    top: .5rem;
    left: .5rem;
    padding: .15rem .6rem;
    border-radius: 999px;
    background: rgba(30, 19, 49, .78);
    color: #fff;
    font-size: .75rem;
    font-weight: 600;
}

.photo-editor {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: .5rem;
    padding: .6rem;
    border-top: 1px solid var(--line);
}
.photo-editor:has(details[open]) { grid-template-columns: 1fr; }

.photo-editor button,
.photo-editor summary {
    width: 100%;
    min-height: 38px;
    padding: .3rem .5rem;
    border-radius: .55rem;
    font-size: .88rem;
    font-weight: 600;
}
.photo-editor summary.button { background: var(--soft); border-color: #e2d0f4; color: #4a2477; }
.photo-editor summary.button:hover { background: #e7d6f8; }
.photo-editor button.danger { background: #fff; border-color: #efcfd8; }
.photo-editor button.danger:hover { background: #fdecf1; }

.photo-editor details[open] { padding: .65rem; border-radius: .65rem; background: #faf6fe; border: 1px solid #eadcf8; }
.photo-editor details[open] > summary { margin-bottom: .3rem; }
.photo-editor details label { margin: .5rem 0; font-size: .85rem; }
.photo-editor .primary { margin-top: .4rem; background: var(--accent); border-color: var(--accent); color: #fff; }
.photo-editor .primary:hover { background: var(--accent-dark); }

@media (max-width: 900px) {
    .dashboard { display: block; }

    .sidebar {
        position: sticky;
        top: 0;
        z-index: 20;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: .6rem;
        height: auto;
        padding: .7rem 1rem;
    }
    .sidebar .brand { margin: 0; }
    .nav-toggle { display: inline-flex; background: #402753; border-color: #674d7d; color: #fff; }
    .nav-toggle:hover { background: #4d2f66; }
    .sidebar nav { display: none; flex-basis: 100%; padding-top: .3rem; }
    .sidebar nav.open { display: grid; }

    .gallery-layout { grid-template-columns: 1fr; }
    .album-list { position: static; max-height: none; }
    .album-list h2 { margin-bottom: .5rem; }
    .album-list-items { display: flex; gap: .5rem; overflow-x: auto; padding-bottom: .4rem; scroll-snap-type: x proximity; }
    .album-link { flex: 0 0 auto; border: 1px solid var(--line); scroll-snap-align: start; }
    .album-link[aria-current] { box-shadow: none; border-color: var(--accent); }
}

@media (max-width: 560px) {
    .workspace { padding: .85rem; }
    .photo-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .6rem; }
    .photo-editor { padding: .5rem; gap: .4rem; }
    .add-photo > summary { width: 100%; }
}

@media (max-width: 340px) {
    .photo-grid { grid-template-columns: 1fr; }
}

@media (prefers-reduced-motion: reduce) {
    * { transition: none !important; scroll-behavior: auto !important; }
}

.album-content > h2, .album-link > span:first-child { overflow-wrap: anywhere; }
.photo-editor form, .photo-editor label { min-width: 0; }
@media (max-width: 560px) {
    .photo-editor details[open] { min-width: 0; }
}
DEGREE_CSS;
        exit;
    case 'js':
        header('Content-Type: text/javascript; charset=utf-8');
        echo <<<'DEGREE_JS'
'use strict';

const menu = document.querySelector('.nav-toggle');
const nav = document.querySelector('#admin-nav');
if (menu && nav) {
    const setMenu = (open) => {
        menu.setAttribute('aria-expanded', String(open));
        menu.textContent = open ? 'Close ▴' : 'Menu ▾';
        nav.classList.toggle('open', open);
    };
    menu.addEventListener('click', () => setMenu(menu.getAttribute('aria-expanded') !== 'true'));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') setMenu(false);
    });
}

document.addEventListener('submit', (event) => {
    const confirmation = event.submitter?.dataset.confirm;
    if (confirmation && !window.confirm(confirmation)) {
        event.preventDefault();
    }
});

const password = document.querySelector('#admin-password');
const passwordToggle = document.querySelector('#toggle-password');
if (password && passwordToggle) {
    passwordToggle.hidden = false;
    passwordToggle.addEventListener('click', () => {
        const show = password.type === 'password';
        password.type = show ? 'text' : 'password';
        passwordToggle.setAttribute('aria-pressed', String(show));
        passwordToggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    });
}

const loginForm = document.getElementById('loginForm');

if (loginForm) {
    const username = loginForm.querySelector('[name="username"]');
    const passwordInput = loginForm.querySelector('[name="password"]');

    const usernameError = document.createElement('span');
    const passwordError = document.createElement('span');

    usernameError.className = 'field-error';
    passwordError.className = 'field-error';

    username.after(usernameError);
    passwordInput.closest('.password-field').after(passwordError);

    loginForm.addEventListener('submit', function (e) {
        let valid = true;

        usernameError.textContent = '';
        passwordError.textContent = '';

        username.classList.remove('input-error');
        passwordInput.classList.remove('input-error');

        if (username.value.trim() === '') {
            usernameError.textContent = 'Please enter your username.';
            username.classList.add('input-error');
            valid = false;
        }

        if (passwordInput.value === '') {
            passwordError.textContent = 'Please enter your password.';
            passwordInput.classList.add('input-error');
            valid = false;
        }

        if (!valid) {
            e.preventDefault();
        }
    });

    username.addEventListener('input', function () {
        usernameError.textContent = '';
        username.classList.remove('input-error');
    });

    passwordInput.addEventListener('input', function () {
        passwordError.textContent = '';
        passwordInput.classList.remove('input-error');
    });
}


DEGREE_JS;
        exit;
}

function esc(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function field(array $input, string $name): string
{
    return is_string($input[$name] ?? null) ? $input[$name] : '';
}

function siteSource(): string
{
    $content = @file_get_contents(GALLERY_PAGE);
    if ($content === false) {
        throw new DomainException('The website gallery.html could not be read.');
    }
    return $content;
}

function parseGallery(string $html): DOMDocument
{
    if (!class_exists(DOMDocument::class)) {
        throw new DomainException('Enable the PHP DOM extension.');
    }
    $dom = new DOMDocument('1.0', 'UTF-8');
    $previous = libxml_use_internal_errors(true);
    try {
        if (!$dom->loadHTML('<?xml encoding="UTF-8">' . $html, LIBXML_NONET)) {
            throw new DomainException('Could not open the gallery markup.');
        }
    } finally {
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
    }
    return $dom;
}

function nodes(DOMNode $node, string $expression): array
{
    $root = $node instanceof DOMDocument ? $node : $node->ownerDocument;
    return iterator_to_array((new DOMXPath($root))->query($expression, $node), false);
}

function hasClass(string $class): string
{
    return 'contains(concat(" ", normalize-space(@class), " "), " ' . $class . ' ")';
}

function section(DOMNode $node, string $tag, string $class): DOMElement
{
    $found = nodes($node, './/' . $tag . '[' . hasClass($class) . ']');
    if (count($found) !== 1 || !$found[0] instanceof DOMElement) {
        throw new DomainException('The gallery layout differs from the supplied Degree College website.');
    }
    return $found[0];
}

function tag(DOMNode $node, string $name): DOMElement
{
    $found = nodes($node, './/' . $name)[0] ?? null;
    if (!$found instanceof DOMElement) {
        throw new DomainException('A section heading or photo is missing from the gallery.');
    }
    return $found;
}

function albums(DOMDocument $dom): array
{
    return nodes(section($dom, 'div', 'gdc-gal-pro-grid'), './section[' . hasClass('gdc-gal-pro-section') . ']');
}

function cards(DOMElement $album): array
{
    return nodes(section($album, 'div', 'gdc-grid-layout'), './div[' . hasClass('gdc-grid-box') . '][.//img]');
}

function node(DOMDocument $dom, string $name, array $attrs = [], string $text = ''): DOMElement
{
    $element = $dom->createElement($name);
    foreach ($attrs as $attr => $value) {
        $element->setAttribute($attr, $value);
    }
    if ($text !== '') {
        $element->appendChild($dom->createTextNode($text));
    }
    return $element;
}

function replacePart(string $html, string $pattern, DOMElement $element): string
{
    $markup = $element->ownerDocument->saveHTML($element);
    $result = preg_replace_callback($pattern, fn () => $markup, $html, -1, $count);
    if ($count !== 1 || $result === null) {
        throw new DomainException('The expected gallery block could not be located. The page was not published.');
    }
    return $result;
}

function saveUpload(array $file): string
{
    if (!function_exists('imagecreatefromstring') || !function_exists('imagewebp')) {
        throw new DomainException('Enable PHP GD with WebP support for photo uploads.');
    }
    $temp = $file['tmp_name'] ?? '';
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK
        || !is_uploaded_file($temp) || filesize($temp) > 8 * 1024 * 1024) {
        throw new DomainException('Choose a photo up to 8 MB. Check your PHP upload limits if needed.');
    }
    $info = @getimagesize($temp);
    if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)
        || $info[0] > 6000 || $info[1] > 6000 || $info[0] * $info[1] > 12000000) {
        throw new DomainException('Use JPG, PNG or WebP, up to 12 megapixels and 6,000 px per side.');
    }
    $image = @imagecreatefromstring(file_get_contents($temp));
    if ($image === false) {
        throw new DomainException('Could not decode this photo.');
    }
    if (!imageistruecolor($image)) {
        imagepalettetotruecolor($image);
    }
    imagealphablending($image, false);
    imagesavealpha($image, true);
    $folder = __DIR__ . '/media';
    if (!is_dir($folder) && !@mkdir($folder, 0755)) {
        throw new DomainException('PHP needs write access to the admin folder to create media.');
    }
    $name = bin2hex(random_bytes(16)) . '.webp';
    $target = $folder . '/' . $name;
    if (!imagewebp($image, $target, 90) || !@getimagesize($target)) {
        @unlink($target);
        throw new DomainException('Could not save the uploaded photo.');
    }
    return basename(__DIR__) . '/media/' . $name;
}

function postIndex(string $name): int
{
    $value = field($_POST, $name);
    if (!preg_match('/\A[0-9]{1,9}\z/', $value)) {
        throw new DomainException('Select a valid album or photo.');
    }
    return (int) $value;
}

function applyChange(string $html, string $action, int &$active, string &$upload): string
{
    $dom = parseGallery($html);
    $grid = section($dom, 'div', 'gdc-gal-pro-grid');
    $active = postIndex('album');
    $album = albums($dom)[$active] ?? null;
    if (!$album) {
        throw new DomainException('This album no longer exists.');
    }

    if ($action === 'photo_add') {
        $upload = saveUpload($_FILES['image'] ?? []);
        $photo = node($dom, 'img', [
            'src' => $upload, 'alt' => trim(tag($album, 'h2')->textContent), 'loading' => 'lazy',
        ]);
        $card = node($dom, 'div', ['class' => 'gdc-grid-box', 'onclick' => 'viewImage(this)']);
        $card->appendChild($photo);
        section($album, 'div', 'gdc-grid-layout')->appendChild($card);
    } else {
        $card = cards($album)[postIndex('photo')] ?? null;
        if (!$card) {
            throw new DomainException('This photo no longer exists.');
        }
        if ($action === 'photo_remove') {
            $card->parentNode->removeChild($card);
        } elseif ($action === 'photo_edit') {
            $upload = saveUpload($_FILES['image'] ?? []);
            $photo = tag($card, 'img');
            $photo->setAttribute('src', $upload);
            foreach (['srcset', 'sizes', 'width', 'height'] as $attribute) {
                $photo->removeAttribute($attribute);
            }
        } else {
            throw new DomainException('Choose a supported photo action.');
        }
    }

    return replacePart(
        $html,
        '~<div\b[^>]*class="gdc-gal-pro-grid"[^>]*>.*?</div>(?=\s*<div\b[^>]*id="gdcProLightbox")~s',
        $grid
    );
}

function withLock(string $name, callable $operation): mixed
{
    $file = @fopen(PRIVATE_DIR . '/' . $name . '.lock', 'c+');
    if (!$file) {
        throw new DomainException('Check that PHP can write to the private folder.');
    }
    try {
        if (!flock($file, LOCK_EX)) {
            throw new DomainException('The gallery is busy. Try again.');
        }
        return $operation($file);
    } finally {
        fclose($file);
    }
}

function galleryDb(): PDO
{
    global $dbConfig;
    static $connection;
    if ($connection instanceof PDO) {
        return $connection;
    }
    if ($dbConfig['password'] === 'REPLACE_WITH_MYSQL_PASSWORD' || $dbConfig['password'] === '') {
        throw new DomainException('Set the MySQL password at the top of index.php.');
    }
    if (!extension_loaded('pdo_mysql')) {
        throw new DomainException('Enable the pdo_mysql PHP extension.');
    }
    try {
        $pdo = new PDO(
            'mysql:host=' . $dbConfig['host'] . ';dbname=' . $dbConfig['name'] . ';charset=utf8mb4',
            $dbConfig['username'],
            $dbConfig['password'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES => false]
        );
        $pdo->exec(
            'CREATE TABLE IF NOT EXISTS gallery_backups (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                action_name VARCHAR(32) NOT NULL,
                html LONGTEXT NOT NULL,
                created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
        );
        $connection = $pdo;
        return $connection;
    } catch (PDOException $error) {
        error_log('Degree gallery database connection/schema error: ' . $error->getCode());
        throw new DomainException('Could not open the database. Check the MySQL name, username, password and user access.');
    }
}

function publishChange(string $action, int $album): int
{
    return withLock('gallery', function () use ($action, $album) {
        $db = galleryDb();
        $before = siteSource();
        if (!hash_equals(hash('sha256', $before), field($_POST, 'revision'))) {
            throw new DomainException('The gallery has changed. Reload it before editing again.');
        }
        $upload = '';
        $temp = '';
        try {
            $after = applyChange($before, $action, $album, $upload);
            $temp = tempnam(dirname(GALLERY_PAGE), '.degree-gallery-');
            if (!$temp || file_put_contents($temp, $after) !== strlen($after) || !chmod($temp, 0644)
                || siteSource() !== $before) {
                throw new DomainException('Could not prepare gallery.html. Check file permissions and reload.');
            }
            $backup = $db->prepare('INSERT INTO gallery_backups (action_name, html) VALUES (?, ?)');
            $backup->execute([$action, $before]);
            if (siteSource() !== $before || !rename($temp, GALLERY_PAGE)) {
                throw new DomainException('Could not publish gallery.html. Reload before trying again.');
            }
        } catch (Throwable $error) {
            if ($upload !== '') {
                @unlink(__DIR__ . '/media/' . basename($upload));
            }
            throw $error;
        } finally {
            if ($temp && is_file($temp)) {
                @unlink($temp);
            }
        }
        return $album;
    });
}

function loginAllowed(string $user, string $password, array $config): bool
{
    $key = hash('sha256', $_SERVER['REMOTE_ADDR'] ?? 'unknown');
    return withLock('login-' . $key, function ($file) use ($user, $password, $config) {
        $attempts = json_decode(stream_get_contents($file), true) ?: [];
        $attempts = array_values(array_filter($attempts, fn ($time) => $time > time() - 900));
        if (count($attempts) >= 8) {
            throw new DomainException('Too many attempts. Try again in 15 minutes.');
        }
        $match = hash_equals(hash('sha256', $config['password']), hash('sha256', $password))
            && hash_equals($config['username'], $user);
        $attempts[] = time();
        $data = json_encode($match ? [] : $attempts);
        rewind($file);
        if (!ftruncate($file, 0) || fwrite($file, $data) !== strlen($data) || !fflush($file)) {
            throw new DomainException('Could not update login protection.');
        }
        return $match;
    });
}

function photoLink(string $source): string
{
    if (preg_match('~^(?:https?://|/)~i', $source)) {
        return $source;
    }
    return '../' . $source;
}

$siteRoot = dirname(__DIR__);
$siteParent = dirname($siteRoot);
$privateParent = strtolower(basename($siteParent)) === 'htdocs' ? dirname($siteParent) : $siteParent;
define('PRIVATE_DIR', $privateParent . '/degree-gallery-private');
define('GALLERY_PAGE', $siteRoot . '/gallery.html');

header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header("Content-Security-Policy: default-src 'self'; img-src 'self' https:; form-action 'self'; base-uri 'none'; frame-ancestors 'none'");

$host = strtolower($_SERVER['HTTP_HOST'] ?? '');
$local = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)
    && preg_match('~\A(?:localhost|127\.0\.0\.1|\[::1\])(?::[0-9]+)?\z~', $host);
$https = !empty($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) !== 'off';
if (!$https && !$local) {
    http_response_code(403);
    exit('Use HTTPS to open the admin panel.');
}

if (trim($config['username']) === '' || strlen($config['password']) < 9
    || $config['password'] === 'REPLACE_WITH_A_UNIQUE_PASSWORD') {
    http_response_code(503);
    exit('Set a username and a unique password of at least 9 characters at the top of index.php.');
}

if ((!is_dir(PRIVATE_DIR) && !@mkdir(PRIVATE_DIR, 0700) && !is_dir(PRIVATE_DIR))
    || !is_writable(PRIVATE_DIR)) {
    http_response_code(503);
    exit('PHP could not create or write to degree-gallery-private beside the public web folder.');
}

$cookiePath = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? '/gnyanodayadegreecollege-admin/index.php'), '/') . '/';
session_name('GNY_DEGREE_GALLERY');
if (!session_start([
    'cookie_path' => $cookiePath, 'cookie_secure' => $https, 'cookie_httponly' => true,
    'cookie_samesite' => 'Strict', 'use_strict_mode' => true, 'use_only_cookies' => true,
])) {
    http_response_code(503);
    exit('Could not start PHP sessions.');
}

$version = hash('sha256', $config['username'] . "\0" . $config['password']);
if (isset($_SESSION['seen']) && time() - $_SESSION['seen'] > 1800) {
    $_SESSION = [];
    session_regenerate_id(true);
}
$loggedIn = ($_SESSION['version'] ?? '') === $version;
if ($loggedIn) {
    $_SESSION['seen'] = time();
}
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$csrf = $_SESSION['csrf'];

function redirect(int $album = 0): never
{
    header('Location: index.php?album=' . $album, true, 303);
    exit;
}

function hidden(string $key, string $value): void
{
    echo '<input type="hidden" name="' . esc($key) . '" value="' . esc($value) . '">';
}

function formStart(string $csrf, string $revision, string $action, int $album = 0, ?int $photo = null): void
{
    echo '<form method="post" enctype="multipart/form-data" class="stack">';
    hidden('csrf', $csrf);
    hidden('revision', $revision);
    hidden('action', $action);
    hidden('album', (string) $album);
    if ($photo !== null) {
        hidden('photo', (string) $photo);
    }
}

function photoInput(string $label): void
{
    ?>
    <label><?= esc($label) ?>
        <input name="image" type="file" accept="image/jpeg,image/png,image/webp" required>
    </label>
    <?php
}

$error = '';
$notice = $_SESSION['notice'] ?? '';
unset($_SESSION['notice']);
$active = max(0, (int) field($_GET, 'album'));

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    try {
        if (!hash_equals($csrf, field($_POST, 'csrf'))) {
            throw new DomainException('This form expired or exceeded the server upload limit. Reload and try again.');
        }
        $action = field($_POST, 'action');
        if ($action === 'login' && !$loggedIn) {
           if (trim(field($_POST, 'username')) === '') {
    throw new DomainException('Please enter your username.');
}

if (field($_POST, 'password') === '') {
    throw new DomainException('Please enter your password.');
}

if (!loginAllowed(trim(field($_POST, 'username')), field($_POST, 'password'), $config)) {
    throw new DomainException('Invalid username or password. Please try again.');
}
            galleryDb();
            session_regenerate_id(true);
            $_SESSION = ['version' => $version, 'seen' => time()];
            redirect();
        }
        if (!$loggedIn) {
            throw new DomainException('Sign in to continue.');
        }
        if ($action === 'logout') {
            $_SESSION = [];
            session_destroy();
            setcookie(session_name(), '', [
                'expires' => 1, 'path' => $cookiePath, 'secure' => $https, 'httponly' => true, 'samesite' => 'Strict',
            ]);
            redirect();
        }
        $messages = [

            'photo_add' => 'Photo added at the end of the album.',
            'photo_edit' => 'Photo updated.',
            'photo_remove' => 'Photo removed from the gallery.',
        ];
        if (isset($messages[$action])) {
            $active = publishChange($action, $active);
            $_SESSION['notice'] = $messages[$action];
            redirect($active);
        }
        throw new DomainException('Choose a supported photo action.');
    } catch (DomainException $failure) {
        $error = $failure->getMessage();
    } catch (Throwable $failure) {
        error_log($failure->getMessage());
        $error = 'Could not complete the request. Check the PHP error log.';
    }
}

$gallery = [];
$album = null;
$revision = '';
if ($loggedIn) {
    try {
        $html = siteSource();
        $dom = parseGallery($html);
        $gallery = albums($dom);
        $active = min($active, max(0, count($gallery) - 1));
        $album = $gallery[$active] ?? null;
        $revision = hash('sha256', $html);
    } catch (DomainException $failure) {
        $error = $failure->getMessage();
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $loggedIn ? 'Photo gallery' : 'Sign in' ?> | Gnyanodaya Degree College</title>
   <link rel="stylesheet" href="index.php?asset=css&amp;v=6">
<script src="index.php?asset=js&amp;v=6" defer></script>
</head>
<body class="<?= $loggedIn ? 'dashboard' : 'login-screen' ?>">
<?php if (!$loggedIn): ?>
    <main class="login-card">
        <div class="brand"><span class="brand-mark" aria-hidden="true">G</span><div>Gnyanodaya<small>Degree College administration</small></div></div>
        <h1>Sign in</h1>
        <?php if ($error): ?><p class="alert" role="alert"><?= esc($error) ?></p><?php endif; ?>
       <form method="post" class="stack" id="loginForm" novalidate>
            <?php hidden('csrf', $csrf); ?>
            <label>Username <input required name="username" maxlength="60" autocomplete="username"></label>
            <div class="password-field">
                <label for="admin-password">Password</label>
                <input id="admin-password" required type="password" name="password" autocomplete="current-password">
                <button id="toggle-password" class="password-toggle" type="button" aria-label="Show password" aria-pressed="false" aria-controls="admin-password" hidden>
                    <svg class="eye-on" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/><circle cx="12" cy="12" r="2.5"/></svg>
                    <svg class="eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 3l18 18M10 6.2c.6-.1 1.3-.2 2-.2 6.5 0 10 6 10 6a17 17 0 0 1-2.4 2.8M6.2 7.7C3.5 9.5 2 12 2 12s3.5 6 10 6a17 17 0 0 0 4.1-.5"/></svg>
                </button>
            </div>
            <button class="primary" name="action" value="login">Sign in</button>
        </form>
        <a class="back-link" href="../">Open college website</a>
    </main>
<?php else: ?>
    <aside class="sidebar">
        <a class="brand" href="index.php"><span class="brand-mark" aria-hidden="true">G</span><div>Gnyanodaya<small>Degree College administration</small></div></a>
        <button class="nav-toggle" type="button" aria-controls="admin-nav" aria-expanded="false">Menu ▾</button>
        <nav id="admin-nav" aria-label="Admin navigation">
            <a href="index.php" aria-current="page">Photo gallery</a>
            <a href="../gallery.html" target="_blank" rel="noopener">Open public gallery</a>
            <form method="post">
                <?php hidden('csrf', $csrf); ?>
                <button class="signout" name="action" value="logout">Sign out</button>
            </form>
        </nav>
    </aside>
    <main class="workspace">
        <header class="masthead"><div><p class="eyebrow">gnyanodayadegreecollege.com</p><h1>Photo gallery</h1></div>
            <?php if ($revision !== ''): ?><span class="live-badge">Live gallery</span><?php endif; ?>
        </header>
        <?php if ($notice): ?><p class="notice" role="status"><?= esc($notice) ?></p><?php endif; ?>
        <?php if ($error): ?><p class="alert" role="alert"><?= esc($error) ?></p><?php endif; ?>
        <?php if ($revision !== ''): ?>
            <div class="gallery-layout">
                <section class="card album-list">
                    <h2>Albums</h2>
                    <div class="album-list-items">
                        <?php foreach ($gallery as $index => $item): ?>
                            <a class="album-link" href="?album=<?= $index ?>" <?= $active === $index ? 'aria-current="page"' : '' ?>>
                                <span><?= esc(trim(tag($item, 'h2')->textContent)) ?></span>
                                <span class="count"><?= count(cards($item)) ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </section>
                <?php if ($album): ?>
                    <?php $albumTitle = trim(tag($album, 'h2')->textContent); ?>
                    <section class="card album-content">
                        <h2><?= esc($albumTitle) ?></h2>
                        <details class="add-photo">
                            <summary class="button">+ Add photo</summary>
                            <?php formStart($csrf, $revision, 'photo_add', $active); photoInput('Choose photo'); ?>
                                <button class="primary">Add to live gallery</button>
                            </form>
                        </details>
                        <div class="photo-grid">
                            <?php foreach (cards($album) as $index => $card): ?>
                                <?php $photo = tag($card, 'img'); ?>
                                <article class="photo">
                                    <div class="photo-media">
                                        <img src="<?= esc(photoLink($photo->getAttribute('src'))) ?>" alt="<?= esc($photo->getAttribute('alt')) ?>" loading="lazy">
                                        <span class="photo-number">Photo <?= $index + 1 ?></span>
                                    </div>
                                    <div class="photo-editor">
                                        <details>
                                            <summary class="button">Edit</summary>
                                            <?php formStart($csrf, $revision, 'photo_edit', $active, $index); photoInput('Choose replacement photo'); ?>
                                                <button class="primary">Save photo</button>
                                            </form>
                                        </details>
                                        <?php formStart($csrf, $revision, 'photo_remove', $active, $index); ?>
                                            <button class="danger" data-confirm="Remove this photo from the live gallery?">Remove</button>
                                        </form>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    </section>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </main>
<?php endif; ?>
</body>
</html>