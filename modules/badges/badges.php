<?php
session_start();
include_once(__DIR__ . '/../../config.php');
include_once("./../../fonctions.inc.php");

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
connect();

// La session peut avoir expiré alors que le cookie "remember_token" est encore valide.
restore_session_from_cookie();
if (empty($_SESSION['login_user'])) {
    header('Location: /adherent.php');
    exit();
}

$badges = get_badges_utilisateur();
$total = count($badges['data']);
$obtenus = $badges['obtenus'];
$pourcentage = $total > 0 ? round($obtenus / $total * 100) : 0;

$libelles_niveaux = [
    'standard' => 'Standard',
    'bronze'   => 'Bronze',
    'silver'   => 'Argent',
    'gold'     => 'Or',
];

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes badges</title>

    <!-- Materialize est requis par navbar.php (classes + sidenav mobile) -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>

    <style>
        body {
            background-color: #181c1f;
            color: #e0e0e0;
            margin: 0;
        }

        .badges-page {
            max-width: 1000px;
            margin: 0 auto;
            padding: 32px 16px 8px;
        }

        .badges-head {
            display: flex;
            flex-wrap: wrap;
            align-items: baseline;
            justify-content: space-between;
            gap: 4px 16px;
            margin-bottom: 12px;
        }

        .badges-head h3 {
            margin: 0;
        }

        .badges-count {
            font-size: 15px;
            color: #9fb2c0;
        }

        .badges-count strong {
            color: #ffa518;
            font-weight: 700;
        }

        .badges-progress {
            height: 6px;
            border-radius: 3px;
            background: rgba(255, 255, 255, .08);
            overflow: hidden;
            margin-bottom: 26px;
        }

        .badges-progress span {
            display: block;
            height: 100%;
            border-radius: 3px;
            background: #ffa518;
        }

        .badges-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(134px, 1fr));
            gap: 10px;
            padding-bottom: 32px;
        }

        /* Chaque niveau a sa teinte et son dégradé iridescent */
        .tier-standard { --tier: 127, 143, 156; --holo: linear-gradient(120deg, #6f8494, #a9bccb 25%, #e2ebf1 50%, #8fa3b2 75%, #6f8494); }
        .tier-bronze   { --tier: 214, 140, 86;  --holo: linear-gradient(120deg, #b06a35, #d99362 25%, #f7d9bd 50%, #c47c46 75%, #b06a35); }
        .tier-silver   { --tier: 224, 232, 238; --holo: linear-gradient(120deg, #a9b8c4, #e8eff4 25%, #ffffff 50%, #c3cfd9 75%, #a9b8c4); }
        .tier-gold     { --tier: 255, 196, 80;  --holo: linear-gradient(120deg, #e0910f, #ffc247 25%, #fff3cc 50%, #ffb02e 75%, #e0910f); }

        .badge-card {
            --card-bg: #192d3b;
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 9px;
            width: 100%;
            padding: 17px 10px 13px;
            border: 1.5px solid transparent;
            border-radius: 12px;
            background:
                linear-gradient(var(--card-bg), var(--card-bg)) padding-box,
                var(--holo) border-box;
            color: inherit;
            font: inherit;
            text-align: center;
            cursor: pointer;
            appearance: none;
            overflow: hidden;
            transition: transform .15s ease;
        }

        /* Halo de niveau, allumé par le haut */
        .badge-card::after {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: inherit;
            pointer-events: none;
            background: radial-gradient(120% 80% at 50% 0%, rgba(var(--tier), .18), transparent 62%);
        }

        /* Reflet iridescent qui balaie la carte au survol */
        .badge-card::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: inherit;
            pointer-events: none;
            background: linear-gradient(115deg, transparent 34%, rgba(255, 255, 255, .08) 43%, rgba(255, 214, 140, .16) 47%, rgba(255, 255, 255, .22) 50%, rgba(160, 220, 255, .14) 53%, rgba(255, 255, 255, .08) 57%, transparent 66%);
            background-size: 240% 100%;
            background-position: 130% 0;
            opacity: 0;
            transition: background-position .7s ease, opacity .2s ease;
        }

        /* Les badges obtenus gardent un reflet au repos : effet foil, sans animation */
        .badge-card:not(.badge-card--locked)::before {
            opacity: .3;
            background-position: 45% 0;
        }

        .badge-card:hover {
            --card-bg: #1e3546;
            transform: translateY(-2px);
        }

        .badge-card:hover::before {
            opacity: 1;
            background-position: -30% 0;
        }

        .badge-card:active {
            transform: translateY(0);
        }

        .badge-card:focus-visible {
            outline: 2px solid #ffa518;
            outline-offset: 2px;
        }

        .badge-card > * {
            position: relative;
            z-index: 1;
        }

        .badge-icon {
            font-size: 34px;
            line-height: 1;
            filter: drop-shadow(0 4px 12px rgba(var(--tier), .25));
        }

        .badge-name {
            font: 600 13px/1.3 'Nunito', Arial, sans-serif;
            color: #f2f6f8;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .badge-tier {
            margin-top: auto;
            font: 11px 'Nunito', Arial, sans-serif;
            letter-spacing: .07em;
            text-transform: uppercase;
            color: rgba(var(--tier), .85);
        }

        .badge-card--locked {
            --holo: linear-gradient(120deg, rgba(255, 255, 255, .10), rgba(255, 255, 255, .04));
        }

        .badge-card--locked::after,
        .badge-card--locked::before {
            display: none;
        }

        .badge-card--locked .badge-icon {
            filter: grayscale(1);
            opacity: .35;
        }

        .badge-card--locked .badge-tier {
            color: rgba(var(--tier), .45);
        }

        .badge-card--locked .badge-name {
            color: #7d8f9c;
        }

        .badges-message {
            padding: 20px;
            border: 1px solid rgba(226, 98, 14, .4);
            border-radius: 10px;
            color: #c94f0a;
            font: 14px 'Nunito', Arial, sans-serif;
        }

        /* Détail d'un badge */
        .badge-dialog {
            width: min(420px, calc(100vw - 32px));
            max-height: 88vh;
            padding: 0;
            border: 1.5px solid transparent;
            border-radius: 14px;
            background:
                linear-gradient(#192d3b, #192d3b) padding-box,
                var(--holo, linear-gradient(rgba(255, 255, 255, .08), rgba(255, 255, 255, .08))) border-box;
            color: #e8eef2;
            box-shadow: 0 24px 60px rgba(0, 0, 0, .5);
        }

        .badge-dialog::backdrop {
            background: rgba(8, 15, 20, .78);
        }

        .badge-detail {
            position: relative;
            padding: 28px 24px 22px;
            text-align: center;
            overflow-y: auto;
        }

        .badge-detail__close {
            position: absolute;
            top: 8px;
            right: 8px;
            width: 30px;
            height: 30px;
            padding: 0;
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: #9fb2c0;
            font-size: 22px;
            line-height: 1;
            cursor: pointer;
        }

        .badge-detail__close:hover {
            background: rgba(255, 255, 255, .07);
            color: #fff;
        }

        .badge-detail__close:focus-visible {
            outline: 2px solid #ffa518;
            outline-offset: 1px;
        }

        .badge-detail__icon {
            margin-bottom: 14px;
            font-size: 54px;
            line-height: 1;
            filter: drop-shadow(0 6px 18px rgba(var(--tier), .28));
        }

        .badge-detail.is-locked .badge-detail__icon {
            filter: grayscale(1);
            opacity: .4;
        }

        .badge-icon__glyph {
            font-size: inherit;
            line-height: 1;
        }

        .badge-detail__name {
            margin: 0 0 8px;
            font: 22px/1.2 'Tiny5', Arial, sans-serif;
            color: #fff;
        }

        .badge-detail__tier {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 18px;
            font: 11px 'Nunito', Arial, sans-serif;
            letter-spacing: .07em;
            text-transform: uppercase;
            color: rgba(var(--tier, 159, 178, 192), .9);
        }

        .badge-detail__desc {
            margin: 0 0 18px;
            font: 15px/1.5 'Nunito', Arial, sans-serif;
            color: #d3dee5;
        }

        .badge-detail__cond {
            padding: 12px 14px;
            border-radius: 10px;
            background: rgba(255, 255, 255, .04);
            text-align: left;
        }

        .badge-detail__label {
            display: block;
            margin-bottom: 4px;
            font: 11px 'Nunito', Arial, sans-serif;
            letter-spacing: .07em;
            text-transform: uppercase;
            color: #7f95a4;
        }

        .badge-detail__cond p {
            margin: 0;
            font: 14px/1.45 'Nunito', Arial, sans-serif;
            color: #c6d2da;
        }

        .badge-detail__date {
            margin-top: 16px;
            font: 13px 'Nunito', Arial, sans-serif;
            color: #7f95a4;
        }

        .badge-detail__date.is-earned {
            color: #ffa518;
        }

        body:has(dialog[open]) {
            overflow: hidden;
        }

        @media (max-width: 400px) {
            .badges-page {
                padding: 24px 12px 8px;
            }

            .badges-head h3 {
                font-size: 30px;
            }

            .badge-icon {
                width: 46px;
                height: 46px;
                font-size: 21px;
            }

            .badge-name {
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
    <?php include_once(__DIR__ . '/../../navbar.php'); ?>

    <main class="badges-page">
        <div class="badges-head">
            <h3>Mes badges</h3>
            <div class="badges-count">
                <strong><?= $obtenus ?></strong> / <?= $total ?> débloqué<?= $obtenus === 1 ? '' : 's' ?>
            </div>
        </div>

        <div class="badges-progress" role="progressbar" aria-valuenow="<?= $obtenus ?>" aria-valuemin="0" aria-valuemax="<?= $total ?>" aria-label="Badges débloqués">
            <span style="width: <?= $pourcentage ?>%"></span>
        </div>

        <?php if (!$badges['success']): ?>
            <p class="badges-message">Impossible de charger les badges pour le moment.</p>
        <?php else: ?>
            <div class="badges-grid">
                <?php foreach ($badges['data'] as $badge): ?>
                    <?php
                    preg_match("/<div class='message'>(.*?)<\/div>/s", $badge['description'], $message);
                    preg_match("/<div='deblo'>(.*?)<\/div>/s", $badge['description'], $deblo);
                    $texte = trim($message[1] ?? '');
                    $condition = trim($deblo[1] ?? '');
                    $niveau = $badge['niveau'];
                    $libelle = $libelles_niveaux[$niveau] ?? ucfirst($niveau);
                    $obtenu = !empty($badge['date_obtention']);
                    ?>
                    <button type="button"
                            class="badge-card tier-<?= htmlspecialchars($niveau) ?><?= $obtenu ? '' : ' badge-card--locked' ?>"
                            data-name="<?= htmlspecialchars($badge['nom_badge'], ENT_QUOTES) ?>"
                            data-icon="<?= htmlspecialchars($badge['icone'], ENT_QUOTES) ?>"
                            data-tier="<?= htmlspecialchars($niveau, ENT_QUOTES) ?>"
                            data-label="<?= htmlspecialchars($libelle, ENT_QUOTES) ?>"
                            data-desc="<?= htmlspecialchars($texte, ENT_QUOTES) ?>"
                            data-cond="<?= htmlspecialchars($condition, ENT_QUOTES) ?>"
                            data-date="<?= $obtenu ? date('d/m/Y', strtotime($badge['date_obtention'])) : '' ?>">
                        <span class="badge-icon" aria-hidden="true"><span class="badge-icon__glyph"><?= htmlspecialchars($badge['icone']) ?></span></span>
                        <span class="badge-name"><?= htmlspecialchars($badge['nom_badge']) ?></span>
                        <span class="badge-tier"><?= htmlspecialchars($libelle) ?></span>
                    </button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <dialog class="badge-dialog" id="badgeDialog" aria-labelledby="badgeDetailName">
        <div class="badge-detail" id="badgeDetail">
            <button type="button" class="badge-detail__close" id="badgeDetailClose" aria-label="Fermer">&times;</button>
            <div class="badge-detail__icon" aria-hidden="true"><span class="badge-icon__glyph" id="badgeDetailGlyph"></span></div>
            <h2 class="badge-detail__name" id="badgeDetailName"></h2>
            <div class="badge-detail__tier" id="badgeDetailTier"></div>
            <p class="badge-detail__desc" id="badgeDetailDesc"></p>
            <div class="badge-detail__cond">
                <span class="badge-detail__label">Comment l'obtenir</span>
                <p id="badgeDetailCond"></p>
            </div>
            <div class="badge-detail__date" id="badgeDetailDate"></div>
        </div>
    </dialog>

    <script>
    (function () {
        var dialog = document.getElementById('badgeDialog');
        var detail = document.getElementById('badgeDetail');
        var glyph = document.getElementById('badgeDetailGlyph');
        var name = document.getElementById('badgeDetailName');
        var tier = document.getElementById('badgeDetailTier');
        var desc = document.getElementById('badgeDetailDesc');
        var cond = document.getElementById('badgeDetailCond');
        var date = document.getElementById('badgeDetailDate');

        function openBadge(card) {
            var d = card.dataset;
            var obtenu = d.date !== '';

            dialog.className = 'badge-dialog tier-' + d.tier;
            detail.className = 'badge-detail' + (obtenu ? '' : ' is-locked');
            glyph.textContent = d.icon;
            name.textContent = d.name;
            tier.textContent = d.label;
            desc.textContent = d.desc;
            cond.textContent = d.cond || 'Condition non renseignée.';
            date.textContent = obtenu ? 'Obtenu le ' + d.date : 'Pas encore débloqué';
            date.className = 'badge-detail__date' + (obtenu ? ' is-earned' : '');

            if (!dialog.open) {
                dialog.showModal();
            }
        }

        document.querySelectorAll('.badge-card').forEach(function (card) {
            card.addEventListener('click', function () {
                openBadge(card);
            });
        });

        document.getElementById('badgeDetailClose').addEventListener('click', function () {
            dialog.close();
        });

        // Un clic sur le fond ferme, un clic dans la carte non.
        dialog.addEventListener('click', function (event) {
            if (event.target === dialog) {
                dialog.close();
            }
        });
    })();
    </script>

    <?php include_once(__DIR__ . '/../../footer.php'); ?>
</body>
</html>
