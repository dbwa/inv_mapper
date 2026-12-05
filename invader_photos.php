<?php
// Photos d'un invader pour le popup de la carte. Chargées à l'ouverture du
// popup : le geojson de départ ne contient plus les URLs des images (67 % de
// son poids), ni les dates/crédits.
session_start();
include_once(__DIR__ . '/config.php');
include_once(__DIR__ . '/fonctions.inc.php');
connect();
restore_session_from_cookie();
require_login();

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: private, max-age=60');

$name = is_string($_GET['name'] ?? null) ? trim($_GET['name']) : '';
if ($name === '' || strlen($name) > 20 || !preg_match('/^[A-Za-z0-9_.-]+$/', $name)) {
    http_response_code(400);
    echo json_encode(['error' => 'invader inconnu']);
    exit;
}

$pdo = connect();
$stmt = $pdo->prepare('SELECT image1, image2, image3 FROM etat WHERE inv_name = ? LIMIT 1');
$stmt->execute([$name]);
$etat = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$etat) {
    http_response_code(404);
    echo json_encode(['error' => 'invader inconnu']);
    exit;
}

$stmt = $pdo->prepare("
    SELECT photo_path, DATE_FORMAT(upload_date, '%Y-%m-%d') AS jour, login, credit
    FROM user_photos
    WHERE inv_name = ? AND validated = 1
    ORDER BY upload_date DESC
    LIMIT 3
");
$stmt->execute([$name]);
$photos = $stmt->fetchAll(PDO::FETCH_ASSOC);

$images = [];
$add = function ($path, $date, $credit) use (&$images) {
    if (!is_string($path) || $path === '' || strpos($path, 'None') !== false) {
        return;
    }
    $images[] = ['src' => $path, 'date' => $date, 'credit' => $credit];
};

// Même priorité que l'ancien geojson : gros plan officiel, puis la photo
// utilisateur la plus récente, puis la photo officielle.
$add('./img_invader/' . $etat['image1'], '', 'invader spotter');
foreach ([1, 2] as $i) {
    $photo = $photos[$i - 1] ?? null;
    if ($photo) {
        $add($photo['photo_path'], $photo['jour'], $photo['credit'] ? $photo['login'] : '');
    } else {
        $add('./img_invader/' . $etat['image' . ($i + 1)], '', 'invader spotter');
    }
}

// Proposition d'upload : moins de 3 photos validées, ou la plus ancienne des
// trois a plus de 2 ans.
$more = count($photos) < 3
    || strtotime($photos[count($photos) - 1]['jour']) < strtotime('-2 years');

echo json_encode(['images' => $images, 'more_p' => $more]);
