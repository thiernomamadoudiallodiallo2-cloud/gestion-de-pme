<?php
require_once 'config.php';
verifierAuthentification();

$action = $_GET['action'] ?? '';
$message = '';

// Enregistrer une vente
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enregistrer_vente'])) {
    $client_id = intval($_POST['client_id'] ?? 0);
    $montant = floatval($_POST['montant'] ?? 0);
    $date = $_POST['date'] ?? date('Y-m-d');
    
    // Validation
    if (empty($client_id) || $montant <= 0) {
        $message = '<div class="error">Client et montant positif sont obligatoires</div>';
    } else {
        $remise = calculerRemise($montant);
        $montant_final = $montant - $remise;
        
        $nouvelleVente = [
            'id' => genererID($_SESSION['ventes']),
            'client_id' => $client_id,
            'montant' => $montant,
            'date' => $date,
            'remise' => $remise,
            'montant_final' => $montant_final
        ];
        
        $_SESSION['ventes'][] = $nouvelleVente;
        $message = '<div class="success">Vente enregistrée avec succès! Remise: ' . number_format($remise, 0, ',', ' ') . ' ' . CURRENCY . '</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Ventes - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <?php include 'header.php'; ?>
        
        <main>
            <h1>Gestion des Ventes</h1>
            
            <?php echo $message; ?>
            
            <?php if ($action === 'add'): ?>
                <section class="form-section">
                    <h2>Enregistrer une nouvelle vente</h2>
                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="client_id">Client *</label>
                            <select id="client_id" name="client_id" required>
                                <option value="">Sélectionnez un client</option>
                                <?php foreach ($_SESSION['clients'] as $client): ?>
                                <option value="<?php echo $client['id']; ?>">
                                    <?php echo htmlspecialchars($client['nom'] . ' ' . $client['prenom'] . ' (' . $client['type'] . ')'); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="montant">Montant (<?php echo CURRENCY; ?>) *</label>
                                <input type="number" id="montant" name="montant" required 
                                       min="0" step="100" 
                                       placeholder="Ex: 50000">
                            </div>
                            <div class="form-group">
                                <label for="date">Date</label>
                                <input type="date" id="date" name="date" 
                                       value="<?php echo date('Y-m-d'); ?>">
                            </div>
                        </div>
                        
                        <div class="remise-info">
                            <h3>Politique de remise:</h3>
                            <ul>
                                <li>≥ 100 000 <?php echo CURRENCY; ?> → 10% de remise</li>
                                <li>≥ 50 000 <?php echo CURRENCY; ?> → 5% de remise</li>
                                <li>&lt; 50 000 <?php echo CURRENCY; ?> → 0% de remise</li>
                            </ul>
                        </div>
                        
                        <div class="form-buttons">
                            <button type="submit" name="enregistrer_vente" class="btn btn-primary">
                                Enregistrer la vente
                            </button>
                            <a href="ventes.php" class="btn btn-secondary">Annuler</a>
                        </div>
                    </form>
                </section>
            <?php else: ?>
                <section class="action-bar">
                    <a href="ventes.php?action=add" class="btn btn-primary">
                        + Enregistrer une vente
                    </a>
                </section>
                
                <section class="list-section">
                    <h2>Historique des ventes</h2>
                    
                    <?php if (empty($_SESSION['ventes'])): ?>
                        <p>Aucune vente enregistrée.</p>
                    <?php else: ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Client</th>
                                    <th>Montant HT</th>
                                    <th>Remise</th>
                                    <th>Montant final</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($_SESSION['ventes'] as $vente): 
                                    $client = array_filter($_SESSION['clients'], function($c) use ($vente) {
                                        return $c['id'] == $vente['client_id'];
                                    });
                                    $client = reset($client);
                                ?>
                                <tr>
                                    <td><?php echo $vente['id']; ?></td>
                                    <td><?php echo htmlspecialchars($client['nom'] . ' ' . $client['prenom']); ?></td>
                                    <td><?php echo number_format($vente['montant'], 0, ',', ' '); ?> <?php echo CURRENCY; ?></td>
                                    <td><?php echo number_format($vente['remise'], 0, ',', ' '); ?> <?php echo CURRENCY; ?></td>
                                    <td><strong><?php echo number_format($vente['montant_final'], 0, ',', ' '); ?> <?php echo CURRENCY; ?></strong></td>
                                    <td><?php echo $vente['date']; ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        
                        <div class="stats-summary">
                            <?php
                            $totalVentes = 0;
                            $totalRemise = 0;
                            foreach ($_SESSION['ventes'] as $vente) {
                                $totalVentes += $vente['montant_final'];
                                $totalRemise += $vente['remise'];
                            }
                            $moyenneVente = count($_SESSION['ventes']) > 0 ? $totalVentes / count($_SESSION['ventes']) : 0;
                            ?>
                            <h3>Récapitulatif</h3>
                            <p>Chiffre d'affaires total: <strong><?php echo number_format($totalVentes, 0, ',', ' '); ?> <?php echo CURRENCY; ?></strong></p>
                            <p>Total remises appliquées: <?php echo number_format($totalRemise, 0, ',', ' '); ?> <?php echo CURRENCY; ?></p>
                            <p>Vente moyenne: <?php echo number_format($moyenneVente, 0, ',', ' '); ?> <?php echo CURRENCY; ?></p>
                        </div>
                    <?php endif; ?>
                </section>
            <?php endif; ?>
        </main>
        
        <?php include 'footer.php'; ?>
    </div>
</body>
</html>