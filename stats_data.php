<?php
// Données des 4 tableaux de stats2.php, pour DataTables en mode server-side.
// Évite d'envoyer 3 500 lignes de HTML à chaque chargement de la page.
session_start();
include_once(__DIR__ . '/config.php');
include_once(__DIR__ . '/fonctions.inc.php');
connect();
restore_session_from_cookie();
require_login();

$user = $_SESSION['login_name'] ?? '';
$table = is_string($_GET['table'] ?? null) ? $_GET['table'] : '';

// Description de chaque tableau : requête, colonnes cherchables, tri, export CSV.
$tables = [
    'flash' => [
        'select' => "uf.inv_name, uf.date_flash, etat.points, etat.etat AS etat_inv,
                     etat.image1 AS image, villes.fr_ville AS ville",
        'from' => "FROM user_flash uf
                   JOIN etat ON etat.inv_name = uf.inv_name
                   JOIN villes ON villes.short_name = SUBSTRING_INDEX(uf.inv_name, '_', 1)",
        'where' => "uf.user_name = ?",
        'search' => ["uf.inv_name", "etat.etat", "villes.fr_ville", "uf.date_flash"],
        'order' => [0 => "uf.inv_name", 2 => "etat.points", 3 => "etat.etat",
                    4 => "uf.date_flash", 5 => "villes.fr_ville"],
        'default' => "uf.date_flash DESC, uf.inv_name",
        'csv' => ['invader', 'points', 'état', 'date', 'ville'],
    ],
    'etat' => [
        'select' => "msu.inv_name, msu.etat AS etat_user, etat.etat AS etat_off,
                     etat.image1 AS image, villes.fr_ville AS ville",
        'from' => "FROM modif_state_user msu
                   JOIN etat ON etat.inv_name = msu.inv_name
                   JOIN villes ON villes.short_name = SUBSTRING_INDEX(msu.inv_name, '_', 1)",
        'where' => "msu.user_name = ?",
        'search' => ["msu.inv_name", "msu.etat", "etat.etat", "villes.fr_ville"],
        'order' => [0 => "msu.inv_name", 2 => "msu.etat", 3 => "etat.etat", 4 => "villes.fr_ville"],
        'default' => "msu.inv_name",
        'csv' => ['invader', 'mon état', 'état officiel', 'ville'],
    ],
    'positions' => [
        'select' => "uf.inv_name, uf.lon, uf.lat, etat.points, etat.etat AS etat_inv,
                     etat.image1 AS image, villes.fr_ville AS ville",
        'from' => "FROM positions uf
                   LEFT JOIN etat ON etat.inv_name = uf.inv_name
                   JOIN villes ON villes.short_name = SUBSTRING_INDEX(etat.inv_name, '_', 1)",
        'where' => "uf.photo = ?",
        'search' => ["uf.inv_name", "etat.etat", "villes.fr_ville", "etat.points"],
        'order' => [0 => "uf.inv_name", 2 => "etat.points", 3 => "uf.lon", 4 => "uf.lat",
                    5 => "etat.etat", 6 => "villes.fr_ville"],
        'default' => "uf.inv_name",
        'csv' => ['invader', 'points', 'lon', 'lat', 'état', 'ville'],
    ],
    'photos' => [
        'select' => "up.inv_name, up.photo_path, up.credit, up.status, up.upload_date,
                     up.validation_date, etat.points, villes.fr_ville AS ville",
        'from' => "FROM user_photos up
                   LEFT JOIN etat ON etat.inv_name = up.inv_name
                   LEFT JOIN villes ON villes.short_name = SUBSTRING_INDEX(up.inv_name, '_', 1)",
        'where' => "up.login = ? AND up.status <> 'rejected'",
        'search' => ["up.inv_name", "up.status", "up.upload_date", "villes.fr_ville"],
        'order' => [0 => "up.inv_name", 2 => "up.status", 3 => "up.credit",
                    4 => "up.upload_date", 5 => "up.validation_date", 6 => "etat.points",
                    7 => "villes.fr_ville"],
        'default' => "up.upload_date DESC, up.inv_name",
        'csv' => ['invader', 'photo', 'statut', 'crédit', 'envoyée le', 'validée le', 'points', 'ville'],
    ],
];

if (!isset($tables[$table])) {
    http_response_code(400);
    echo json_encode(['error' => 'Tableau inconnu']);
    exit;
}
$cfg = $tables[$table];

function h($v)
{
    return htmlspecialchars((string) $v, ENT_QUOTES);
}

function inv_image($image, $inv)
{
    return "<img class='inv-thumb' loading='lazy' width='25' height='25' src='"
        . h('/img_invader/' . $image) . "' alt='Invader " . h($inv)
        . "' onerror=\"this.src='/img/placeholder.png'\">";
}

// Recherche commune (LIKE sur les colonnes texte).
$searchParam = $_GET['search'] ?? null;
$q = is_string($_GET['q'] ?? null)
    ? trim($_GET['q'])
    : trim((string) (is_array($searchParam) ? ($searchParam['value'] ?? '') : ''));
$where = ' WHERE ' . $cfg['where'];
$params = [$user];
if ($q !== '') {
    $parts = [];
    foreach ($cfg['search'] as $col) {
        $parts[] = "IFNULL($col, '') LIKE ?";
        $params[] = '%' . $q . '%';
    }
    $where .= ' AND (' . implode(' OR ', $parts) . ')';
}

// Tri : on n'accepte que les colonnes déclarées.
// DataTables envoie order[0][column]/order[0][dir], l'export envoie order/dir à plat.
$orderParam = $_GET['order'] ?? null;
$orderCol = is_array($orderParam) && is_array($orderParam[0] ?? null)
    ? (int) ($orderParam[0]['column'] ?? 0)
    : (int) $orderParam;
$orderDirRaw = is_array($orderParam) && is_array($orderParam[0] ?? null)
    ? ($orderParam[0]['dir'] ?? '')
    : (is_string($_GET['dir'] ?? null) ? $_GET['dir'] : '');
$orderDir = strtolower((string) $orderDirRaw) === 'desc' ? 'DESC' : 'ASC';
$orderBy = isset($cfg['order'][$orderCol])
    ? $cfg['order'][$orderCol] . ' ' . $orderDir
    : $cfg['default'];

$pdo = connect();

if (!empty($_GET['export'])) {
    $stmt = $pdo->prepare("SELECT STRAIGHT_JOIN {$cfg['select']} {$cfg['from']}{$where} ORDER BY $orderBy");
    $stmt->execute($params);
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $table . '.csv"');
    echo "\xEF\xBB\xBF"; // BOM pour Excel
    $out = fopen('php://output', 'w');
    fputcsv($out, $cfg['csv'], ',', '"', '');
    while ($r = $stmt->fetch(PDO::FETCH_ASSOC)) {
        if ($table === 'flash') {
            $r = [$r['inv_name'], $r['points'], $r['etat_inv'], $r['date_flash'], $r['ville']];
        } elseif ($table === 'etat') {
            $r = [$r['inv_name'], $r['etat_user'], $r['etat_off'], $r['ville']];
        } elseif ($table === 'positions') {
            $r = [$r['inv_name'], $r['points'], $r['lon'], $r['lat'], $r['etat_inv'], $r['ville']];
        } else {
            $r = [$r['inv_name'], $r['photo_path'], $r['status'],
                $r['credit'] == 1 ? 'oui' : 'non', $r['upload_date'],
                $r['validation_date'] ?: '', $r['points'], $r['ville']];
        }
        fputcsv($out, $r, ',', '"', '');
    }
    exit;
}

$countStmt = $pdo->prepare("SELECT STRAIGHT_JOIN COUNT(*) {$cfg['from']} WHERE {$cfg['where']}");
$countStmt->execute([$user]);
$total = (int) $countStmt->fetchColumn();

$filtered = $total;
if ($q !== '') {
    $fStmt = $pdo->prepare("SELECT STRAIGHT_JOIN COUNT(*) {$cfg['from']}{$where}");
    $fStmt->execute($params);
    $filtered = (int) $fStmt->fetchColumn();
}

$start = max(0, (int) ($_GET['start'] ?? 0));
$length = max(1, min(100, (int) ($_GET['length'] ?? 10)));

$stmt = $pdo->prepare("SELECT STRAIGHT_JOIN {$cfg['select']} {$cfg['from']}{$where} ORDER BY $orderBy LIMIT $start, $length");
$stmt->execute($params);

$data = [];
while ($r = $stmt->fetch(PDO::FETCH_ASSOC)) {
    if ($table === 'flash') {
        $inv = $r['inv_name'];
        $data[] = [
            h($inv),
            inv_image($r['image'], $inv),
            h($r['points']),
            h($r['etat_inv']),
            h($r['date_flash']),
            h($r['ville']),
            "<button type='button' id='del_flash_" . h($inv) . "' class='btn-icon btn-icon--danger'"
                . " title='Supprimer le flash' aria-label='Supprimer le flash " . h($inv) . "'"
                . " onclick='click_to_NON_flash(" . json_encode($inv) . ")'>"
                . "<i class='fa fa-trash' aria-hidden='true'></i></button>",
        ];
    } elseif ($table === 'etat') {
        $inv = $r['inv_name'];
        $data[] = [
            h($inv),
            inv_image($r['image'], $inv),
            h($r['etat_user']),
            h($r['etat_off']),
            h($r['ville']),
            "<div class='action-buttons'>"
                . "<input type='button' class='btn-small' value='OKAY'"
                . " title='Passer en OKAY'"
                . " onclick='click_to_reactive(" . json_encode($inv) . ")'>"
                . "<input type='button' class='btn-small btn-small--danger' value='détruit'"
                . " title='Passer en détruit'"
                . " onclick='click_to_detruit(" . json_encode($inv) . ")'>"
                . "</div>",
        ];
    } elseif ($table === 'positions') {
        $inv = $r['inv_name'];
        $data[] = [
            h($inv),
            inv_image($r['image'], $inv),
            h($r['points']),
            h($r['lon']),
            h($r['lat']),
            h($r['etat_inv']),
            h($r['ville']),
            "<button type='button' class='btn-icon btn-icon--danger'"
                . " title='Retirer de la carte (la base ne sera pas modifiée)'"
                . " aria-label='Supprimer la contribution " . h($inv) . "'"
                . " onclick='delete_position_invader_base(" . json_encode($inv) . ")'>"
                . "<i class='fa fa-trash' aria-hidden='true'></i></button>",
        ];
    } else {
        $inv = $r['inv_name'];
        $statut = $r['status'] === 'accepted'
            ? "<span class='photo-status accepted'>En ligne</span>"
            : "<span class='photo-status pending'>En attente de modération</span>";
        $thumb = '/img_thumb.php?f=' . urlencode(basename((string) $r['photo_path']));
        $data[] = [
            h($inv),
            "<a href='" . h($r['photo_path']) . "' target='_blank'>"
                . "<img class='photo-thumb' loading='lazy' width='60' height='60' src='" . h($thumb) . "'"
                . " alt='Photo de " . h($inv) . "' onerror=\"this.src='/img/placeholder.png'\"></a>",
            $statut,
            $r['credit'] == 1 ? 'oui' : 'non',
            h($r['upload_date']),
            h($r['validation_date'] ?: '—'),
            h($r['points']),
            h($r['ville']),
        ];
    }
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode([
    'draw' => (int) ($_GET['draw'] ?? 0),
    'recordsTotal' => $total,
    'recordsFiltered' => $filtered,
    'data' => $data,
]);
