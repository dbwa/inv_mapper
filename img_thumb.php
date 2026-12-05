<?php
// Vignette carrée générée à la demande et mise en cache.
//
// f = chemin relatif (img/user_img/... ou img_invader/...) ; un simple nom de
//     fichier reste accepté et pointe vers img/user_img (page stats).
// w = 960 pour les écrans haute densité, 480 pour le popup, 120 sinon. Trois
//     tailles seulement, pour borner le nombre de fichiers de cache.
//
// Sert le popup de la carte en ~50 Ko (480 px) ou ~180 Ko (960 px) au lieu de
// la photo d'origine (~500 Ko). L'original n'est chargé qu'au zoom.
$f = is_string($_GET['f'] ?? null) ? str_replace('\\', '/', trim($_GET['f'])) : '';
$w = (int) ($_GET['w'] ?? 0);
$size = $w >= 900 ? 960 : ($w >= 300 ? 480 : 120);

if ($f === '' || strpos($f, '..') !== false || strpos($f, "\0") !== false) {
    http_response_code(400);
    exit;
}

// Ancien appel (stats) : ?f=PA_123.webp, sans dossier.
if (strpos($f, '/') === false) {
    if (!preg_match('/^[A-Za-z0-9._-]+\.(jpe?g|png|webp)$/i', $f)) {
        http_response_code(400);
        exit;
    }
    $rel = 'img/user_img/' . $f;
} else {
    $rel = ltrim($f, '/');
    if (!preg_match('#^(img/user_img|img_invader)/[A-Za-z0-9._/-]+\.(jpe?g|png|webp)$#i', $rel)
        || strpos($rel, '/thumbs/') !== false) {
        http_response_code(400);
        exit;
    }
}

$src = realpath(__DIR__ . '/' . $rel);
$allowed = false;
foreach ([__DIR__ . '/img/user_img', __DIR__ . '/img_invader'] as $root) {
    $root = realpath($root);
    if ($src !== false && $root !== false && str_starts_with($src, $root . '/')) {
        $allowed = true;
    }
}
if (!$allowed || !is_file($src)) {
    http_response_code(404);
    exit;
}

$info = @getimagesize($src);
$mime = ($info !== false) ? image_type_to_mime_type($info[2]) : 'image/jpeg';

// Un seul dossier inscriptible (celui des photos utilisateur), quel que soit
// le fichier source. Le nom de cache inclut la taille demandée.
$cacheDir = __DIR__ . '/img/user_img/thumbs';
$dst = $cacheDir . '/' . sha1($rel) . '-' . $size . '.jpg';

if (!is_file($dst) || filemtime($dst) < filemtime($src)) {
    $image = null;
    if ($info !== false) {
        switch ($info[2]) {
            case IMAGETYPE_JPEG: $image = @imagecreatefromjpeg($src); break;
            case IMAGETYPE_PNG:  $image = @imagecreatefrompng($src); break;
            case IMAGETYPE_WEBP: $image = @imagecreatefromwebp($src); break;
        }
    }

    // Si GD ne sait pas lire le fichier, on sert l'original (dégradé mais lisible).
    if (!$image) {
        header('Content-Type: ' . $mime);
        header('Cache-Control: public, max-age=3600');
        readfile($src);
        exit;
    }

    // Recadrage centré puis redimensionnement.
    $w = imagesx($image);
    $h = imagesy($image);
    $side = min($w, $h);
    $thumb = imagecreatetruecolor($size, $size);
    imagecopyresampled(
        $thumb, $image,
        0, 0, (int) (($w - $side) / 2), (int) (($h - $side) / 2),
        $size, $size, $side, $side
    );
    imagedestroy($image);

    if (is_dir($cacheDir) || @mkdir($cacheDir, 0775, true)) {
        $tmp = tempnam($cacheDir, 'tmp');
        if ($tmp !== false && imagejpeg($thumb, $tmp, 85)) {
            @chmod($tmp, 0644);
            @rename($tmp, $dst);
        } elseif ($tmp !== false) {
            @unlink($tmp);
        }
    }
    imagedestroy($thumb);
}

// Cache non inscriptible (droits) ou source déjà plus petite : on sert
// l'original plutôt qu'une image cassée ou plus lourde.
if (!is_file($dst) || filesize($dst) >= filesize($src)) {
    header('Content-Type: ' . $mime);
    header('Cache-Control: public, max-age=3600');
    readfile($src);
    exit;
}

header('Content-Type: image/jpeg');
header('Cache-Control: public, max-age=31536000, immutable');
header('Content-Length: ' . filesize($dst));
readfile($dst);
