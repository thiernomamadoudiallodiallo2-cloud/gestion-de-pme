<?php
require_once 'config.php';
verifierAuthentification();

// Calcul des statistiques pour le dashboard
$totalClients = count($_SESSION['clients']);
$totalVentes = count($_SESSION['ventes']);
$totalEmployes = count($_SESSION['employes']);

// Calcul du chiffre d'affaires
$chiffreAffaires = 0;
$totalRemises = 0;
$meilleureVente = 0;

foreach ($_SESSION['ventes'] as $vente) {
    $chiffreAffaires += $vente['montant_final'];
    $totalRemises += $vente['remise'];
    if ($vente['montant_final'] > $meilleureVente) {
        $meilleureVente = $vente['montant_final'];
    }
}

$venteMoyenne = $totalVentes > 0 ? $chiffreAffaires / $totalVentes : 0;

// Dernières ventes (5 maximum)
$dernieresVentes = array_slice(array_reverse($_SESSION['ventes']), 0, 5);

// Nombre de clients par type
$clientsParticuliers = 0;
$clientsProfessionnels = 0;
foreach ($_SESSION['clients'] as $client) {
    if ($client['type'] === 'Particulier') {
        $clientsParticuliers++;
    } else {
        $clientsProfessionnels++;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="container">
        <main>
            <div class="welcome">
                <h1><i class="fas fa-tachometer-alt"></i> Tableau de bord</h1>
                <p>Bienvenue, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong> ! 
                   Connecté depuis <?php echo date('H:i'); ?> - 
                   <span class="badge badge-blue"><?php echo ucfirst($_SESSION['username']); ?></span>
                </p>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="float">
                        <i class="fas fa-users" style="font-size: 2rem; color: #3498db;"></i>
                    </div>
                    <h3>Clients</h3>
                    <p class="stat-number"><?php echo $totalClients; ?></p>
                    <p><?php echo $clientsParticuliers; ?> Particuliers</p>
                    <p><?php echo $clientsProfessionnels; ?> Professionnels</p>
                    <a href="clients.php" class="btn btn-secondary mt-2">
                        <i class="fas fa-eye"></i> Voir tous
                    </a>
                </div>
                
                <div class="stat-card">
                    <div class="float">
                        <i class="fas fa-shopping-cart" style="font-size: 2rem; color: #27ae60;"></i>
                    </div>
                    <h3>Chiffre d'affaires</h3>
                    <p class="stat-number big"><?php echo formatMontant($chiffreAffaires); ?></p>
                    <p><?php echo $totalVentes; ?> ventes</p>
                    <p>Moyenne: <?php echo formatMontant($venteMoyenne); ?></p>
                    <a href="ventes.php" class="btn btn-secondary mt-2">
                        <i class="fas fa-chart-line"></i> Détails
                    </a>
                </div>
                
                <div class="stat-card">
                    <div class="float">
                        <i class="fas fa-briefcase" style="font-size: 2rem; color: #9b59b6;"></i>
                    </div>
                    <h3>Employés</h3>
                    <p class="stat-number"><?php echo $totalEmployes; ?></p>
                    <p><?php echo array_sum(array_column($_SESSION['employes'], 'responsable')); ?> responsables</p>
                    <p><?php echo count(array_unique(array_column($_SESSION['employes'], 'service'))); ?> services</p>
                    <a href="employes.php" class="btn btn-secondary mt-2">
                        <i class="fas fa-users-cog"></i> Gérer
                    </a>
                </div>
                
                <div class="stat-card">
                    <div class="float">
                        <i class="fas fa-percentage" style="font-size: 2rem; color: #f39c12;"></i>
                    </div>
                    <h3>Remises</h3>
                    <p class="stat-number"><?php echo formatMontant($totalRemises); ?></p>
                    <p>Meilleure vente: <?php echo formatMontant($meilleureVente); ?></p>
                    <p>Vente moyenne: <?php echo formatMontant($venteMoyenne); ?></p>
                    <a href="statistiques.php" class="btn btn-secondary mt-2">
                        <i class="fas fa-chart-pie"></i> Statistiques
                    </a>
                </div>
            </div>
            
            <div class="section">
                <h2><i class="fas fa-bolt"></i> Actions rapides</h2>
                <div class="quick-actions mt-3">
                    <a href="clients.php?action=add" class="btn btn-primary">
                        <i class="fas fa-user-plus"></i> Ajouter un client
                    </a>
                    <a href="ventes.php?action=add" class="btn btn-primary">
                        <i class="fas fa-cart-plus"></i> Nouvelle vente
                    </a>
                    <a href="employes.php?action=add" class="btn btn-primary">
                        <i class="fas fa-user-tie"></i> Ajouter un employé
                    </a>
                    <a href="statistiques.php" class="btn btn-success">
                        <i class="fas fa-chart-bar"></i> Voir rapports
                    </a>
                </div>
            </div>
            
            <div class="section mt-4">
                <h2><i class="fas fa-history"></i> Dernières ventes</h2>
                <?php if (!empty($dernieresVentes)): ?>
                    <table class="mt-2">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Client</th>
                                <th>Produit</th>
                                <th>Montant</th>
                                <th>Remise</th>
                                <th>Total</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($dernieresVentes as $vente): ?>
                            <tr>
                                <td>#<?php echo $vente['id']; ?></td>
                                <td><?php echo htmlspecialchars($vente['client_nom']); ?></td>
                                <td><?php echo htmlspecialchars($vente['produit']); ?></td>
                                <td><?php echo formatMontant($vente['montant']); ?></td>
                                <td class="<?php echo $vente['remise'] > 0 ? 'text-success' : ''; ?>">
                                    <?php echo formatMontant($vente['remise']); ?>
                                </td>
                                <td><strong><?php echo formatMontant($vente['montant_final']); ?></strong></td>
                                <td><?php echo $vente['date']; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="alert info mt-2">
                        <i class="fas fa-info-circle"></i> Aucune vente enregistrée.
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="decorative-line mt-4"></div>
            
            <div class="performance-evaluation mt-4">
                <?php
                $performance = '';
                $performanceClass = '';
                if ($chiffreAffaires > 500000) {
                    $performance = "Excellente";
                    $performanceClass = "excellent";
                } elseif ($chiffreAffaires > 200000) {
                    $performance = "Satisfaisante";
                    $performanceClass = "good";
                } else {
                    $performance = "À améliorer";
                    $performanceClass = "poor";
                }
                ?>
                <div class="performance-indicator <?php echo $performanceClass; ?>">
                    <h3><i class="fas fa-chart-line"></i> Performance commerciale: <?php echo $performance; ?></h3>
                    <p>Basée sur le chiffre d'affaires total de <?php echo formatMontant($chiffreAffaires); ?></p>
                    
                    <div class="progress-bar mt-2">
                        <div class="progress" style="width: <?php echo min(100, ($chiffreAffaires / 500000) * 100); ?>%;"></div>
                    </div>
                    
                    <div class="stats-summary mt-3">
                        <div class="form-row">
                            <div>
                                <strong>Objectif:</strong> 500,000 <?php echo CURRENCY; ?>
                            </div>
                            <div>
                                <strong>Atteint:</strong> <?php echo number_format(($chiffreAffaires / 500000) * 100, 1); ?>%
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        
        <?php include 'footer.php'; ?>
    </div>
</body>
</html>