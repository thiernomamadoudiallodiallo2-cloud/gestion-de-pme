<?php
require_once 'config.php';
verifierAuthentification();

// Calcul des statistiques
$totalVentes = 0;
$totalRemise = 0;
$meilleureVente = 0;
$datesVentes = [];
$ventesParMois = [];

foreach ($_SESSION['ventes'] as $vente) {
    $totalVentes += $vente['montant_final'];
    $totalRemise += $vente['remise'];
    
    if ($vente['montant_final'] > $meilleureVente) {
        $meilleureVente = $vente['montant_final'];
    }
    
    // Grouper par mois
    $mois = date('Y-m', strtotime($vente['date']));
    if (!isset($ventesParMois[$mois])) {
        $ventesParMois[$mois] = 0;
    }
    $ventesParMois[$mois] += $vente['montant_final'];
}

$nombreVentes = count($_SESSION['ventes']);
$moyenneVente = $nombreVentes > 0 ? $totalVentes / $nombreVentes : 0;

// Ventes par type de client
$ventesParticuliers = 0;
$ventesProfessionnels = 0;

foreach ($_SESSION['ventes'] as $vente) {
    // Trouver le client correspondant
    foreach ($_SESSION['clients'] as $client) {
        if ($client['id'] == $vente['client_id']) {
            if ($client['type'] === 'Particulier') {
                $ventesParticuliers += $vente['montant_final'];
            } else {
                $ventesProfessionnels += $vente['montant_final'];
            }
            break;
        }
    }
}

// Calcul pourcentage
$pourcentageParticuliers = $totalVentes > 0 ? ($ventesParticuliers / $totalVentes * 100) : 0;
$pourcentageProfessionnels = $totalVentes > 0 ? ($ventesProfessionnels / $totalVentes * 100) : 0;

// Top 5 meilleures ventes
$ventesTriees = $_SESSION['ventes'];
usort($ventesTriees, function($a, $b) {
    return $b['montant_final'] - $a['montant_final'];
});
$topVentes = array_slice($ventesTriees, 0, 5);

// Évaluation de performance
if ($totalVentes > 500000) {
    $performance = "Excellente";
    $performanceClass = "excellent";
    $performanceIcon = "fas fa-trophy";
    $performanceColor = "#27ae60";
} elseif ($totalVentes > 200000) {
    $performance = "Satisfaisante";
    $performanceClass = "good";
    $performanceIcon = "fas fa-check-circle";
    $performanceColor = "#f39c12";
} else {
    $performance = "À améliorer";
    $performanceClass = "poor";
    $performanceIcon = "fas fa-exclamation-triangle";
    $performanceColor = "#e74c3c";
}

// Statistiques employés
$totalEmployes = count($_SESSION['employes']);
$totalResponsables = array_sum(array_column($_SESSION['employes'], 'responsable'));
$services = array_unique(array_column($_SESSION['employes'], 'service'));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    .chart-container {
        background: white;
        padding: 20px;
        border-radius: var(--border-radius);
        box-shadow: var(--shadow-sm);
        margin: 20px 0;
    }
    .chart-bar {
        height: 30px;
        background: #f0f0f0;
        border-radius: 15px;
        margin: 10px 0;
        overflow: hidden;
        position: relative;
    }
    .chart-fill {
        height: 100%;
        border-radius: 15px;
        transition: width 1s ease;
    }
    .chart-label {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: white;
        font-weight: bold;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
    }
    .month-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin: 20px 0;
    }
    .month-card {
        background: white;
        padding: 15px;
        border-radius: var(--border-radius-sm);
        box-shadow: var(--shadow-sm);
        text-align: center;
    }
    .progress-circle {
        width: 100px;
        height: 100px;
        margin: 0 auto 15px;
        border-radius: 50%;
        background: conic-gradient(
            var(--secondary-color) <?php echo min(100, ($totalVentes / 500000) * 100 * 3.6); ?>deg,
            #f0f0f0 0deg
        );
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }
    .progress-circle::before {
        content: '';
        position: absolute;
        width: 80px;
        height: 80px;
        background: white;
        border-radius: 50%;
    }
    .progress-value {
        position: relative;
        z-index: 1;
        font-weight: bold;
        font-size: 1.2rem;
        color: var(--primary-color);
    }
    .stat-badge {
        display: inline-block;
        padding: 5px 10px;
        background: var(--light-color);
        border-radius: 20px;
        margin: 5px;
        font-size: 0.9rem;
    }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="container">
        <main>
            <div class="action-bar">
                <h1><i class="fas fa-chart-bar"></i> Tableau de bord statistiques</h1>
                <div class="quick-actions">
                    <a href="dashboard.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Retour
                    </a>
                    <button onclick="window.print()" class="btn btn-primary">
                        <i class="fas fa-print"></i> Imprimer
                    </button>
                </div>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="progress-circle">
                        <div class="progress-value">
                            <?php echo number_format(($totalVentes / max(1, 500000)) * 100, 0); ?>%
                        </div>
                    </div>
                    <h3>Objectif CA</h3>
                    <p class="stat-number"><?php echo formatMontant($totalVentes); ?></p>
                    <p>Sur 500,000 <?php echo CURRENCY; ?></p>
                </div>
                
                <div class="stat-card">
                    <h3><i class="fas fa-chart-line"></i> Chiffre d'affaires</h3>
                    <p class="stat-number big"><?php echo formatMontant($totalVentes); ?></p>
                    <p>Moyenne: <?php echo formatMontant($moyenneVente); ?></p>
                    <p>Meilleure: <?php echo formatMontant($meilleureVente); ?></p>
                </div>
                
                <div class="stat-card">
                    <h3><i class="fas fa-percentage"></i> Remises totales</h3>
                    <p class="stat-number" style="color: #e74c3c;"><?php echo formatMontant($totalRemise); ?></p>
                    <p>Appliquées sur <?php echo $nombreVentes; ?> ventes</p>
                    <p>Taux moyen: <?php echo $totalVentes > 0 ? number_format(($totalRemise / $totalVentes) * 100, 1) : 0; ?>%</p>
                </div>
                
                <div class="stat-card">
                    <h3><i class="fas fa-shopping-cart"></i> Activité</h3>
                    <p class="stat-number"><?php echo $nombreVentes; ?></p>
                    <p><?php echo count($_SESSION['clients']); ?> clients actifs</p>
                    <p><?php echo count(array_unique(array_column($_SESSION['ventes'], 'client_id'))); ?> acheteurs</p>
                </div>
            </div>
            
            <div class="performance-evaluation">
                <div class="performance-indicator <?php echo $performanceClass; ?>" style="border-left-color: <?php echo $performanceColor; ?>;">
                    <h3>
                        <i class="<?php echo $performanceIcon; ?>" style="color: <?php echo $performanceColor; ?>;"></i>
                        Performance commerciale: <span style="color: <?php echo $performanceColor; ?>;"><?php echo $performance; ?></span>
                    </h3>
                    <p>Basée sur le chiffre d'affaires total de <?php echo formatMontant($totalVentes); ?></p>
                    
                    <div class="progress-bar mt-2">
                        <div class="progress" style="width: <?php echo min(100, ($totalVentes / 500000) * 100); ?>%; 
                            background: linear-gradient(90deg, <?php echo $performanceColor; ?>, <?php echo $performanceColor; ?>80);"></div>
                    </div>
                    
                    <div class="form-row mt-3">
                        <div>
                            <strong><i class="fas fa-bullseye"></i> Objectif:</strong> 500,000 <?php echo CURRENCY; ?>
                        </div>
                        <div>
                            <strong><i class="fas fa-flag-checkered"></i> Atteint:</strong> 
                            <?php echo number_format(($totalVentes / 500000) * 100, 1); ?>%
                        </div>
                        <div>
                            <strong><i class="fas fa-chart-line"></i> Restant:</strong> 
                            <?php echo formatMontant(max(0, 500000 - $totalVentes)); ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="section">
                <h2><i class="fas fa-users"></i> Répartition par type de client</h2>
                
                <div class="chart-container">
                    <div class="form-row">
                        <div style="flex: 1;">
                            <h4>Particuliers</h4>
                            <p><?php echo formatMontant($ventesParticuliers); ?></p>
                            <div class="chart-bar">
                                <div class="chart-fill" style="width: <?php echo $pourcentageParticuliers; ?>%; background: #3498db;">
                                    <span class="chart-label"><?php echo number_format($pourcentageParticuliers, 1); ?>%</span>
                                </div>
                            </div>
                        </div>
                        <div style="flex: 1;">
                            <h4>Professionnels</h4>
                            <p><?php echo formatMontant($ventesProfessionnels); ?></p>
                            <div class="chart-bar">
                                <div class="chart-fill" style="width: <?php echo $pourcentageProfessionnels; ?>%; background: #27ae60;">
                                    <span class="chart-label"><?php echo number_format($pourcentageProfessionnels, 1); ?>%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="stats-summary mt-3">
                        <p><i class="fas fa-info-circle"></i> 
                            Les particuliers représentent <?php echo number_format($pourcentageParticuliers, 1); ?>% 
                            du chiffre d'affaires total.
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="section">
                <h2><i class="fas fa-trophy"></i> Top 5 des meilleures ventes</h2>
                
                <?php if (!empty($topVentes)): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Client</th>
                                <th>Produit</th>
                                <th>Montant HT</th>
                                <th>Remise</th>
                                <th>Total</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($topVentes as $index => $vente): ?>
                            <tr>
                                <td>
                                    <span class="badge <?php echo $index < 3 ? 'badge-orange' : 'badge-blue'; ?>">
                                        <?php echo $index + 1; ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($vente['client_nom']); ?></td>
                                <td><?php echo htmlspecialchars($vente['produit']); ?></td>
                                <td><?php echo formatMontant($vente['montant']); ?></td>
                                <td class="text-success">-<?php echo formatMontant($vente['remise']); ?></td>
                                <td><strong><?php echo formatMontant($vente['montant_final']); ?></strong></td>
                                <td><?php echo $vente['date']; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="alert info">
                        <i class="fas fa-info-circle"></i> Aucune vente enregistrée.
                    </div>
                <?php endif; ?>
            </div>
            
            <?php if (!empty($ventesParMois)): ?>
            <div class="section">
                <h2><i class="fas fa-calendar-alt"></i> Ventes par mois</h2>
                
                <div class="month-stats">
                    <?php 
                    $moisFrancais = [
                        '01' => 'Janvier', '02' => 'Février', '03' => 'Mars', '04' => 'Avril',
                        '05' => 'Mai', '06' => 'Juin', '07' => 'Juillet', '08' => 'Août',
                        '09' => 'Septembre', '10' => 'Octobre', '11' => 'Novembre', '12' => 'Décembre'
                    ];
                    
                    foreach ($ventesParMois as $mois => $montant): 
                        list($annee, $numMois) = explode('-', $mois);
                    ?>
                    <div class="month-card">
                        <h4><?php echo $moisFrancais[$numMois] . ' ' . $annee; ?></h4>
                        <p class="stat-number" style="font-size: 1.5rem;"><?php echo formatMontant($montant); ?></p>
                        <p><?php echo count(array_filter($_SESSION['ventes'], function($v) use ($mois) {
                            return date('Y-m', strtotime($v['date'])) == $mois;
                        })); ?> ventes</p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <div class="section">
                <h2><i class="fas fa-calculator"></i> Indicateurs clés</h2>
                
                <div class="stats-grid">
                    <div class="stat-card">
                        <h3>Panier moyen</h3>
                        <p class="stat-number"><?php echo formatMontant($moyenneVente); ?></p>
                        <p>Par transaction</p>
                    </div>
                    
                    <div class="stat-card">
                        <h3>Taux de remise</h3>
                        <p class="stat-number"><?php echo $totalVentes > 0 ? number_format(($totalRemise / $totalVentes) * 100, 1) : 0; ?>%</p>
                        <p>Moyenne globale</p>
                    </div>
                    
                    <div class="stat-card">
                        <h3>Clients actifs</h3>
                        <p class="stat-number"><?php echo count(array_unique(array_column($_SESSION['ventes'], 'client_id'))); ?></p>
                        <p>Sur <?php echo count($_SESSION['clients']); ?> inscrits</p>
                    </div>
                    
                    <div class="stat-card">
                        <h3>Fréquence</h3>
                        <p class="stat-number">
                            <?php echo count($_SESSION['clients']) > 0 ? 
                                number_format($nombreVentes / count($_SESSION['clients']), 1) : 0; ?>
                        </p>
                        <p>Ventes par client</p>
                    </div>
                </div>
            </div>
            
            <div class="recommendations">
                <div class="recommendation-card">
                    <h3><i class="fas fa-lightbulb"></i> Recommandations stratégiques</h3>
                    
                    <ul>
                        <?php if ($performance === "À améliorer"): ?>
                            <li><i class="fas fa-rocket" style="color: #e74c3c;"></i> Augmenter les efforts de prospection commerciale</li>
                            <li><i class="fas fa-bullseye" style="color: #e74c3c;"></i> Cibler davantage les clients professionnels</li>
                            <li><i class="fas fa-chart-line" style="color: #e74c3c;"></i> Analyser les causes des faibles performances</li>
                            <li><i class="fas fa-gift" style="color: #e74c3c;"></i> Proposer des promotions ciblées</li>
                        <?php elseif ($performance === "Satisfaisante"): ?>
                            <li><i class="fas fa-check-circle" style="color: #f39c12;"></i> Maintenir le rythme de vente actuel</li>
                            <li><i class="fas fa-user-plus" style="color: #f39c12;"></i> Développer la fidélisation client</li>
                            <li><i class="fas fa-expand-arrows-alt" style="color: #f39c12;"></i> Explorer de nouveaux segments de marché</li>
                            <li><i class="fas fa-star" style="color: #f39c12;"></i> Améliorer l'expérience client</li>
                        <?php else: ?>
                            <li><i class="fas fa-trophy" style="color: #27ae60;"></i> Capitaliser sur la performance actuelle</li>
                            <li><i class="fas fa-chart-pie" style="color: #27ae60;"></i> Diversifier les sources de revenus</li>
                            <li><i class="fas fa-award" style="color: #27ae60;"></i> Récompenser les meilleurs vendeurs</li>
                            <li><i class="fas fa-globe" style="color: #27ae60;"></i> Étudier l'expansion géographique</li>
                        <?php endif; ?>
                    </ul>
                    
                    <div class="decorative-line mt-3"></div>
                    
                    <div class="mt-3">
                        <h4><i class="fas fa-calendar-check"></i> Prochaines actions</h4>
                        <div class="stat-badge">Réunion équipe commerciale</div>
                        <div class="stat-badge">Analyse mensuelle des ventes</div>
                        <div class="stat-badge">Planification trimestrielle</div>
                    </div>
                </div>
            </div>
        </main>
        
        <?php include 'footer.php'; ?>
    </div>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Animation des barres de progression
        const chartFills = document.querySelectorAll('.chart-fill');
        chartFills.forEach(fill => {
            const originalWidth = fill.style.width;
            fill.style.width = '0%';
            setTimeout(() => {
                fill.style.width = originalWidth;
            }, 500);
        });
        
        // Animation du cercle de progression
        const progressCircle = document.querySelector('.progress-circle');
        if (progressCircle) {
            progressCircle.style.opacity = '0';
            progressCircle.style.transform = 'scale(0.5)';
            setTimeout(() => {
                progressCircle.style.transition = 'all 1s ease';
                progressCircle.style.opacity = '1';
                progressCircle.style.transform = 'scale(1)';
            }, 300);
        }
        
        // Mettre à jour la date
        const dateElement = document.createElement('div');
        dateElement.className = 'text-center mt-3 text-muted';
        dateElement.innerHTML = `<i class="fas fa-clock"></i> Statistiques générées le ${new Date().toLocaleDateString('fr-FR')} à ${new Date().toLocaleTimeString('fr-FR', {hour: '2-digit', minute:'2-digit'})}`;
        document.querySelector('main').appendChild(dateElement);
    });
    </script>
</body>
</html>