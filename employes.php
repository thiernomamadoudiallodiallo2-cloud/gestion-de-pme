<?php
require_once 'config.php';
verifierAuthentification();

$action = $_GET['action'] ?? '';
$message = '';

// Ajouter un employé
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter_employe'])) {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $service = $_POST['service'] ?? '';
    $email = trim($_POST['email'] ?? '');
    $responsable = isset($_POST['responsable']) ? true : false;
    
    // Validation
    if (empty($nom) || empty($service) || empty($email)) {
        $message = '<div class="error">Nom, service et email sont obligatoires</div>';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = '<div class="error">Email invalide</div>';
    } else {
        $nouvelEmploye = [
            'id' => genererID($_SESSION['employes']),
            'nom' => $nom,
            'prenom' => $prenom,
            'service' => $service,
            'responsable' => $responsable,
            'email' => $email
        ];
        
        $_SESSION['employes'][] = $nouvelEmploye;
        $message = '<div class="success">Employé ajouté avec succès!</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Employés - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <?php include 'header.php'; ?>
        
        <main>
            <h1>Gestion des Employés</h1>
            
            <?php echo $message; ?>
            
            <?php if ($action === 'add'): ?>
                <section class="form-section">
                    <h2>Ajouter un nouvel employé</h2>
                    <form method="POST" action="">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="nom">Nom *</label>
                                <input type="text" id="nom" name="nom" required 
                                       placeholder="Nom de l'employé">
                            </div>
                            <div class="form-group">
                                <label for="prenom">Prénom</label>
                                <input type="text" id="prenom" name="prenom" 
                                       placeholder="Prénom (optionnel)">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="service">Service *</label>
                            <select id="service" name="service" required>
                                <option value="">Sélectionnez un service</option>
                                <option value="Commercial">Commercial</option>
                                <option value="Comptabilité">Comptabilité</option>
                                <option value="Logistique">Logistique</option>
                                <option value="Ressources Humaines">Ressources Humaines</option>
                                <option value="Direction">Direction</option>
                                <option value="Technique">Technique</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" required 
                                       placeholder="employe@entreprise.sn">
                        </div>
                        
                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="responsable" value="1">
                                <span>Cet employé est un responsable</span>
                            </label>
                        </div>
                        
                        <div class="form-buttons">
                            <button type="submit" name="ajouter_employe" class="btn btn-primary">
                                Ajouter l'employé
                            </button>
                            <a href="employes.php" class="btn btn-secondary">Annuler</a>
                        </div>
                    </form>
                </section>
            <?php else: ?>
                <section class="action-bar">
                    <a href="employes.php?action=add" class="btn btn-primary">
                        + Ajouter un employé
                    </a>
                </section>
                
                <section class="list-section">
                    <h2>Liste des employés</h2>
                    
                    <?php if (empty($_SESSION['employes'])): ?>
                        <p>Aucun employé enregistré.</p>
                    <?php else: ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nom</th>
                                    <th>Prénom</th>
                                    <th>Service</th>
                                    <th>Email</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($_SESSION['employes'] as $employe): ?>
                                <tr>
                                    <td><?php echo $employe['id']; ?></td>
                                    <td><?php echo htmlspecialchars($employe['nom']); ?></td>
                                    <td><?php echo htmlspecialchars($employe['prenom']); ?></td>
                                    <td><?php echo htmlspecialchars($employe['service']); ?></td>
                                    <td><?php echo htmlspecialchars($employe['email']); ?></td>
                                    <td>
                                        <?php if ($employe['responsable']): ?>
                                            <span class="badge badge-red">Responsable</span>
                                        <?php else: ?>
                                            <span class="badge badge-gray">Employé</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        
                        <div class="stats-summary">
                            <h3>Répartition par service</h3>
                            <?php
                            $services = [];
                            foreach ($_SESSION['employes'] as $employe) {
                                $service = $employe['service'];
                                if (!isset($services[$service])) {
                                    $services[$service] = 0;
                                }
                                $services[$service]++;
                            }
                            
                            foreach ($services as $service => $count): ?>
                                <p><?php echo htmlspecialchars($service); ?>: <?php echo $count; ?> employé(s)</p>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </section>
            <?php endif; ?>
        </main>
        
        <?php include 'footer.php'; ?>
    </div>
</body>
</html>