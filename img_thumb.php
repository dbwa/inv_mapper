<?php
// Vignette carrée 120x120 des photos utilisateur, générée à la demande et
// mise en cache. Évite d'envoyer des photos de ~500 Ko pour un affichage 60px.
$dir = __DIR__ . '/img/user_img';
$name = basename(is_string($_GET['f'] ?? null) ? $_GET['f'] : '');

if (!preg_match('/^[A-Za-z0-9._-]+\.(jpe?g|png|webp)$/i', $name)) {
    http_response_code(400);
    exit;
}

$src = $dir . '/' . $name;
if (!is_file($src)) {
    http_response_code(404);
    exit;
}

$cacheDir = $dir . '/thumbs';
$dst = $cacheDir . '/' . $name . '.jpg';
$size = 120;

if (!is_file($dst) || filemtime($dst) < filemtime($src)) {
    $info = @getimagesize($src);
    $mime = ($info !== false) ? image_type_to_mime_type($info[2]) : 'image/jpeg';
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
        if ($tmp !== false && imagejpeg($thumb, $tmp, 82)) {
            @chmod($tmp, 0644);
            @rename($tmp, $dst);
        } elseif ($tmp !== false) {
            @unlink($tmp);
        }
    }
    imagedestroy($thumb);
}

// Cache non inscriptible (droits) : on sert l'original plutôt qu'une image cassée.
if (!is_file($dst)) {
    header('Content-Type: ' . $mime);
    header('Cache-Control: public, max-age=3600');
    readfile($src);
    exit;
}

header('Content-Type: image/jpeg');
header('Cache-Control: public, max-age=31536000, immutable');
header('Content-Length: ' . filesize($dst));
readfile($dst);
