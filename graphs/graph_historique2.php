<?php
//*********
// Historique cumulé des flashs, une courbe par ville.
// Les points sont agrégés par jour (261 jours au lieu de 2 043 horodatages
// pour un gros compte) : le JSON reste petit et le graphique lisible.
//*********

include_once(__DIR__ . '/../fonctions.inc.php');
include_once(__DIR__ . '/../config.php');
connect();

$username = $_SESSION['login_name'] ?? '';

// Convertit #RRGGBB en rgba() pour les aplats semi-transparents du graphique.
function hex_rgba($hex, $alpha)
{
    $hex = ltrim($hex, '#');
    return sprintf(
        'rgba(%d, %d, %d, %.2f)',
        hexdec(substr($hex, 0, 2)),
        hexdec(substr($hex, 2, 2)),
        hexdec(substr($hex, 4, 2)),
        $alpha
    );
}

function data_histo_flash($username)
{
    $pdo = connect();
    $query = "
        WITH liste_ville AS (
            SELECT DISTINCT
                SUBSTRING_INDEX(uf.inv_name, '_', 1) AS short_name,
                COALESCE(villes.fr_ville, SUBSTRING_INDEX(uf.inv_name, '_', 1)) AS ville
            FROM user_flash uf
            LEFT JOIN villes ON SUBSTRING_INDEX(uf.inv_name, '_', 1) = villes.short_name
            WHERE uf.user_name = ? AND uf.inv_name <> ''
        ),
        liste_date AS (
            SELECT DISTINCT DATE(date_flash) AS date_flash
            FROM user_flash
            WHERE user_name = ? AND inv_name <> ''
        ),
        ville_date AS (
            SELECT * FROM liste_ville CROSS JOIN liste_date
        ),
        user_flash_count AS (
            SELECT
                COALESCE(villes.fr_ville, SUBSTRING_INDEX(uf.inv_name, '_', 1)) AS ville,
                DATE(uf.date_flash) AS date_flash,
                COUNT(*) AS ctt
            FROM user_flash uf
            LEFT JOIN villes ON SUBSTRING_INDEX(uf.inv_name, '_', 1) = villes.short_name
            WHERE uf.user_name = ? AND uf.inv_name <> ''
            GROUP BY 1, 2
        ),
        compte AS (
            SELECT
                ville_date.date_flash,
                ville_date.ville,
                COALESCE(uf.ctt, 0) AS flash_count
            FROM ville_date
            LEFT JOIN user_flash_count uf
                   ON uf.ville = ville_date.ville AND uf.date_flash = ville_date.date_flash
        )
        SELECT
            c.date_flash,
            c.ville,
            SUM(c.flash_count) OVER (PARTITION BY c.ville ORDER BY c.date_flash
                ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW) AS flash_count_cumul
        FROM compte c
        ORDER BY 2, 1;";

    $stmt = $pdo->prepare($query);
    $stmt->execute([$username, $username, $username]);
    return $stmt->fetchAll();
}

$datas = data_histo_flash($username);

if (empty($datas)) {
    echo "<p class='grey-text'>Aucun flash enregistré pour le moment.</p>";
    echo "<script>document.getElementById('historyChart').remove();</script>";
} else {
    $groupedData = [];

    foreach ($datas as $d) {
        $ville = $d['ville'];
        if (!isset($groupedData[$ville])) {
            $groupedData[$ville] = [
                'label' => $ville,
                'data' => [],
                'pointRadius' => 0,
                'pointHoverRadius' => 0,
                // Pas de 'stepped' : avec fill 'stack', Chart.js laisse des
                // trous entre les aires (le bas d'une aire ne suit plus le haut
                // de celle du dessous).
                'fill' => 'stack',
            ];
        }
        $groupedData[$ville]['data'][] = [
            'x' => $d['date_flash'],
            'y' => (int) $d['flash_count_cumul'],
        ];
    }

    // Une couleur franchement différente par ville (palette catégorielle Light24,
    // prévue pour ressortir sur fond sombre). Tri par total croissant : la ville
    // la plus flashée passe en orange du site, en haut de l'aire.
    uasort($groupedData, function ($a, $b) {
        $lastA = $a['data'][count($a['data']) - 1]['y'];
        $lastB = $b['data'][count($b['data']) - 1]['y'];
        return $lastA <=> $lastB;
    });

    $palette = [
        '#FD3216', '#00FE35', '#6A76FC', '#FED4C4', '#FE00CE', '#0DF9FF',
        '#F6F926', '#FF9616', '#479B55', '#EEA6FB', '#DC587D', '#D626FF',
        '#6E899C', '#00B5F7', '#B68E00', '#C9FBE5', '#FF0092', '#22FFA7',
        '#E3EE9E', '#86CE00', '#BC7196', '#7E7DCD', '#FC6955', '#E48F72',
    ];

    $count = count($groupedData);
    $i = 0;
    foreach ($groupedData as &$villeData) {
        if ($i === $count - 1) {
            $villeData['backgroundColor'] = 'rgba(255, 165, 24, 0.7)';
            $villeData['borderColor'] = '#ffa518';
        } else {
            $hex = $palette[$i % count($palette)];
            $villeData['backgroundColor'] = hex_rgba($hex, 0.7);
            $villeData['borderColor'] = $hex;
        }
        $villeData['borderWidth'] = 1;
        $i++;
    }
    unset($villeData);

    $jsonResult = json_encode(array_values($groupedData), JSON_NUMERIC_CHECK);

    $graph = "
<script type=\"text/javascript\">
    var ctx = document.getElementById('historyChart').getContext('2d');
    var historyChart = new Chart(ctx, {
        type: 'line',
        data: {
            datasets: $jsonResult
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                intersect: false,
                mode: 'nearest'
            },
            scales: {
                y: {
                    stacked: true,
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(255, 255, 255, 0.1)'
                    },
                    ticks: {
                        color: '#e0e0e0',
                        font: {
                            size: 12
                        },
                        callback: function(value) {
                            return value + ' flash' + (value > 1 ? 's' : '');
                        }
                    }
                },
                x: {
                    type: 'time',
                    time: {
                        unit: 'month',
                        tooltipFormat: 'DD MMM YYYY',
                        displayFormats: {
                            day: 'DD MMM',
                            month: 'MMM YYYY'
                        }
                    },
                    grid: {
                        color: 'rgba(255, 255, 255, 0.1)'
                    },
                    ticks: {
                        color: '#e0e0e0',
                        font: {
                            size: 12
                        },
                        maxRotation: 45,
                        autoSkip: true,
                        maxTicksLimit: 8
                    }
                }
            },
            plugins: {
                legend: {
                    display: window.innerWidth > 600,
                    position: 'top',
                    labels: {
                        color: '#e0e0e0',
                        padding: 10,
                        boxWidth: 10,
                        usePointStyle: true,
                        pointStyle: 'circle',
                        font: {
                            size: 11
                        }
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleFont: {
                        size: 13
                    },
                    bodyFont: {
                        size: 12
                    },
                    padding: 12,
                    displayColors: true,
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': ' + context.parsed.y + ' flashes';
                        }
                    }
                },
                filler: {
                    propagate: true
                }
            },
            animation: {
                duration: 1000,
                easing: 'easeInOutQuart'
            }
        }
    });
</script>";
    echo $graph;
}
