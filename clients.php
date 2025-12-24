<?php
require_once 'config.php';
verifierAuthentification();

$action = $_GET['action'] ?? '';
$message = '';
$success = false;

// Ajouter un client
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter_client'])) {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $type = $_POST['type'] ?? '';
    $email = trim($_POST['email'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    
    // Validation
    $errors = [];
    if (empty($nom)) $errors[] = "Le nom est obligatoire";
    if (empty($type)) $errors[] = "Le type de client est obligatoire";
    if (empty($telephone)) $errors[] = "Le téléphone est obligatoire";
    
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "L'email n'est pas valide";
    }
    
    if (empty($errors)) {
        $nouveauClient = [
            'id' => genererID($_SESSION['clients']),
            'nom' => strtoupper($nom),
            'prenom' => ucwords(strtolower($prenom)),
            'type' => $type,
            'email' => strtolower($email),
            'telephone' => $telephone,
            'date_creation' => date('Y-m-d'),
            'created_by' => $_SESSION['username']
        ];
        
        $_SESSION['clients'][] = $nouveauClient;
        $message = '<div class="alert success"><i class="fas fa-check-circle"></i> Client ajouté avec succès! (ID: ' . $nouveauClient['id'] . ')</div>';
        $success = true;
    } else {
        $message = '<div class="alert error"><i class="fas fa-exclamation-circle"></i> ' . implode('<br>', $errors) . '</div>';
    }
}

// Compter les clients par type
$clientsParticuliers = array_filter($_SESSION['clients'], function($c) {
    return $c['type'] === 'Particulier';
});
$clientsProfessionnels = array_filter($_SESSION['clients'], function($c) {
    return $c['type'] === 'Professionnel';
});
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Clients - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    .text-muted { color: #95a5a6; }
    .table-actions { display: flex; gap: 5px; }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="container">
        <main>
            <div class="action-bar">
                <h1><i class="fas fa-users"></i> Gestion des Clients</h1>
                <a href="clients.php?action=add" class="btn btn-primary">
                    <i class="fas fa-user-plus"></i> Ajouter un client
                </a>
            </div>
            
            <?php echo $message; ?>
            
            <?php if ($action === 'add' && !$success): ?>
                <section class="section">
                    <h2><i class="fas fa-user-plus"></i> Nouveau client</h2>
                    <form method="POST" action="">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="nom">Nom *</label>
                                <input type="text" id="nom" name="nom" required 
                                       placeholder="Ex: DUPONT" value="<?php echo $_POST['nom'] ?? ''; ?>">
                            </div>
                            <div class="form-group">
                                <label for="prenom">Prénom</label>
                                <input type="text" id="prenom" name="prenom" 
                                       placeholder="Ex: Jean" value="<?php echo $_POST['prenom'] ?? ''; ?>">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="type">Type de client *</label>
                                <select id="type" name="type" required>
                                    <option value="">Sélectionnez...</option>
                                    <option value="Particulier" <?php echo ($_POST['type'] ?? '') == 'Particulier' ? 'selected' : ''; ?>>Particulier</option>
                                    <option value="Professionnel" <?php echo ($_POST['type'] ?? '') == 'Professionnel' ? 'selected' : ''; ?>>Professionnel</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="telephone">Téléphone *</label>
                                <input type="tel" id="telephone" name="telephone" required 
                                       placeholder="Ex: 771234567" value="<?php echo $_POST['telephone'] ?? ''; ?>">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" 
                                   placeholder="client@email.com" value="<?php echo $_POST['email'] ?? ''; ?>">
                        </div>
                        
                        <div class="form-buttons">
                            <button type="submit" name="ajouter_client" class="btn btn-primary">
                                <i class="fas fa-save"></i> Enregistrer le client
                            </button>
                            <a href="clients.php" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Annuler
                            </a>
                        </div>
                    </form>
                </section>
            <?php else: ?>
                <div class="stats-grid">
                    <div class="stat-card">
                        <h3><i class="fas fa-users"></i> Total clients</h3>
                        <p class="stat-number"><?php echo count($_SESSION['clients']); ?></p>
                        <p>Enregistrés dans le système</p>
                    </div>
                    <div class="stat-card">
                        <h3><i class="fas fa-user"></i> Particuliers</h3>
                        <p class="stat-number"><?php echo count($clientsParticuliers); ?></p>
                        <?php if (count($_SESSION['clients']) > 0): ?>
                        <p><?php echo round(count($clientsParticuliers)/count($_SESSION['clients'])*100, 1); ?>% du total</p>
                        <?php endif; ?>
                    </div>
                    <div class="stat-card">
                        <h3><i class="fas fa-building"></i> Professionnels</h3>
                        <p class="stat-number"><?php echo count($clientsProfessionnels); ?></p>
                        <?php if (count($_SESSION['clients']) > 0): ?>
                        <p><?php echo round(count($clientsProfessionnels)/count($_SESSION['clients'])*100, 1); ?>% du total</p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <section class="section">
                    <h2><i class="fas fa-list"></i> Liste des clients (<?php echo count($_SESSION['clients']); ?>)</h2>
                    
                    <?php if (empty($_SESSION['clients'])): ?>
                        <div class="alert info">
                            <i class="fas fa-info-circle"></i> Aucun client enregistré.
                            <a href="clients.php?action=add" class="btn btn-sm btn-primary ml-2">
                                <i class="fas fa-user-plus"></i> Ajouter le premier client
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nom complet</th>
                                        <th>Type</th>
                                        <th>Contact</th>
                                        <th>Date création</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($_SESSION['clients'] as $client): ?>
                                    <tr>
                                        <td><span class="badge badge-blue">#<?php echo $client['id']; ?></span></td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($client['nom']); ?></strong>
                                            <?php if (!empty($client['prenom'])): ?>
                                            <br><small><?php echo htmlspecialchars($client['prenom']); ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge <?php echo $client['type'] === 'Particulier' ? 'badge-blue' : 'badge-green'; ?>">
                                                <i class="fas fa-<?php echo $client['type'] === 'Particulier' ? 'user' : 'building'; ?>"></i>
                                                <?php echo $client['type']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div><i class="fas fa-phone"></i> <?php echo htmlspecialchars($client['telephone']); ?></div>
                                            <?php if (!empty($client['email'])): ?>
                                            <div><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($client['email']); ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo $client['date_creation']; ?></td>
                                        <td>
                                            <div class="table-actions">
                                                <button class="btn btn-sm btn-secondary" title="Voir détails">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button class="btn btn-sm btn-primary" title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="mt-3">
                            <p class="text-muted">
                                <i class="fas fa-info-circle"></i> 
                                Affichage de <?php echo count($_SESSION['clients']); ?> client(s)
                            </p>
                        </div>
                    <?php endif; ?>
                </section>
            <?php endif; ?>
        </main>
        
        <?php include 'footer.php'; ?>
    </div>
    
    <script>
    // Script pour gérer les actions
    document.addEventListener('DOMContentLoaded', function() {
        // Bouton Ajouter un client
        const addBtn = document.querySelector('a[href="clients.php?action=add"]');
        if (addBtn) {
            addBtn.addEventListener('click', function(e) {
                if (window.location.search.includes('action=add')) {
                    e.preventDefault();
                    window.scrollTo({ top: document.querySelector('form').offsetTop, behavior: 'smooth' });
                }
            });
        }
        
        // Afficher message de succès temporairement
        const successMsg = document.querySelector('.alert.success');
        if (successMsg) {
            setTimeout(() => {
                successMsg.style.opacity = '0';
                successMsg.style.transition = 'opacity 1s';
                setTimeout(() => successMsg.remove(), 1000);
            }, 3000);
        }
    });
    </script>
</body>
</html>