<?php
// Affichage des erreurs désactivé côté client, mais log côté serveur
ini_set('display_errors', 0);
error_reporting(E_ALL);

// Démarrage du buffer de sortie
ob_start();

session_start();
include_once(__DIR__ . '/../../fonctions.inc.php');
include_once(__DIR__ . '/../../config.php');
$pdo = connect();

// Nettoyage du buffer avant d'envoyer les headers
ob_clean();
header('Content-Type: application/json');

try {
    // Vérification de la connexion utilisateur
    if (!isset($_SESSION['login_user'])) {
        throw new Exception('Utilisateur non connecté');
    }

    // Action modifiant des donnees : jeton CSRF obligatoire.
    if (!csrf_validate()) {
        throw new Exception('Requete refusee (jeton de securite invalide). Rechargez la page.');
    }

    // Vérification des données reçues
    if (!isset($_POST['invader']) || !isset($_FILES['photo'])) {
        throw new Exception('Données manquantes');
    }

    if ($_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Envoi incomplet (code ' . (int) $_FILES['photo']['error'] . '). Réessaie.');
    }

    if ($_FILES['photo']['size'] > 25 * 1024 * 1024) {
        throw new Exception('Photo trop lourde (25 Mo max).');
    }

    $inv_name = basename($_POST['invader']);
    if (!preg_match('/^[A-Za-z0-9_-]{1,20}$/', $inv_name)) {
        throw new Exception('Nom d\'invader invalide');
    }
    $credit = !empty($_POST['showCredit']) ? 1 : 0;
    $login = $_SESSION['login_user'];

    // Récupération de l'id_user
    $stmt = $pdo->prepare("SELECT id FROM users WHERE login = ?");
    $stmt->execute([$login]);
    $user = $stmt->fetch();
    if (!$user) {
        throw new Exception('Utilisateur non trouvé');
    }
    $id_user = $user['id'];

    // Configuration de l'upload
    $upload_dir = __DIR__ . '/../../img/user_img/';
    if (!is_dir($upload_dir) || !is_writable($upload_dir)) {
        throw new Exception('Dossier d\'upload inaccessible');
    }

    // Type réel du fichier, pas seulement son extension : le client envoie
    // maintenant un JPEG compressé, même si l'original était un HEIC.
    $info = @getimagesize($_FILES['photo']['tmp_name']);
    if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) {
        throw new Exception('Format non supporté. Choisis une photo JPEG, PNG ou WebP (pas de HEIC).');
    }

    // Création d'un nom de fichier unique
$filename = $inv_name . '_' . time() . '_' . uniqid() . '.webp';
$filepath = $upload_dir . $filename;
    
    
    // Création de l'image source selon le type
$source_image = null;
switch($info[2]) {
    case IMAGETYPE_JPEG:
        $source_image = imagecreatefromjpeg($_FILES['photo']['tmp_name']);
        break;
    case IMAGETYPE_PNG:
        $source_image = imagecreatefrompng($_FILES['photo']['tmp_name']);
        break;
    case IMAGETYPE_WEBP:
        $source_image = imagecreatefromwebp($_FILES['photo']['tmp_name']);
        break;
}
 
if (!$source_image) {
    throw new Exception('Erreur lors de la lecture de l\'image');
}

//pour corriger l'orientation si ca vient d'un smartphone
if ($info[2] === IMAGETYPE_JPEG) {
    $exif = @exif_read_data($_FILES['photo']['tmp_name']);
    if (!empty($exif['Orientation'])) {
        switch ($exif['Orientation']) {
            case 3:
                $source_image = imagerotate($source_image, 180, 0);
                break;
            case 6:
                $source_image = imagerotate($source_image, -90, 0);
                break;
            case 8:
                $source_image = imagerotate($source_image, 90, 0);
                break;
        }
    }
}

// Securite : si le client n'a pas compresse (vieux cache, API), on borne
// quand meme la taille stockee a 2500 px de cote.
$max_side = 2500;
$width = imagesx($source_image);
$height = imagesy($source_image);
if ($width > $max_side || $height > $max_side) {
    if ($width >= $height) {
        $new_width = $max_side;
        $new_height = (int) round($height * $max_side / $width);
    } else {
        $new_height = $max_side;
        $new_width = (int) round($width * $max_side / $height);
    }
    $resized = imagecreatetruecolor($new_width, $new_height);
    imagecopyresampled($resized, $source_image, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
    imagedestroy($source_image);
    $source_image = $resized;
}


// Conversion et sauvegarde en WebP
if (!imagewebp($source_image, $filepath, 80)) { // 80 = qualité
    imagedestroy($source_image);
    throw new Exception('Erreur lors de la conversion en WebP');
}

// Libération de la mémoire
imagedestroy($source_image);


    // Enregistrement en base
    $stmt = $pdo->prepare("
        INSERT INTO user_photos 
        (id_user, login, inv_name, photo_path, credit) 
        VALUES (?, ?, ?, ?, ?)
    ");
    $photo_path = '/img/user_img/' . $filename;
    $stmt->execute([$id_user, $login, $inv_name, $photo_path, $credit]);

    // Réponse de succès
    $response = [
        'success' => true,
        'message' => 'Photo enregistrÃ©e avec succÃ¨s',
        'filename' => $filename
    ];
    
} catch (Exception $e) {
    // Nettoyage en cas d'erreur
    if (isset($filepath) && file_exists($filepath)) {
        unlink($filepath);
    }
    // Log l'erreur
    error_log("Erreur upload photo: " . $e->getMessage());
    // Réponse d'erreur
    $response = [
        'success' => false,
        'message' => $e->getMessage()
    ];
}

// Les textes du fichier sont en ISO-8859-1 : json_encode() echoue sur un
// accent et renvoie false (reponse vide). On convertit le message si besoin.
$json = json_encode($response);
if ($json === false) {
    $response['message'] = mb_convert_encoding($response['message'], 'UTF-8', 'ISO-8859-1');
    $json = json_encode($response);
}
echo $json;
exit();
?>