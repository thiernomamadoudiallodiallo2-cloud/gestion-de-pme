<?php
session_start();

// Configuration de l'application
define('APP_NAME', 'Gestion PME');
define('CURRENCY', 'FCFA');

// Données utilisateurs (simulées)
$users = [
    'admin' => 'admin123',
    'manager' => 'manager123',
    'user' => 'user123'
];

// Initialisation des données en session
if (!isset($_SESSION['clients'])) {
    $_SESSION['clients'] = [
        ['id' => 1, 'nom' => 'DUPONT', 'prenom' => 'Jean', 'type' => 'Particulier', 'email' => 'jean.dupont@email.com', 'telephone' => '771234567', 'date_creation' => '2024-01-10'],
        ['id' => 2, 'nom' => 'SARL Tech', 'prenom' => '', 'type' => 'Professionnel', 'email' => 'contact@sarltech.sn', 'telephone' => '338765432', 'date_creation' => '2024-01-12'],
        ['id' => 3, 'nom' => 'DIOP', 'prenom' => 'Amina', 'type' => 'Particulier', 'email' => 'amina.diop@email.com', 'telephone' => '776543219', 'date_creation' => '2024-01-15']
    ];
}

if (!isset($_SESSION['ventes'])) {
    $_SESSION['ventes'] = [
        ['id' => 1, 'client_id' => 1, 'client_nom' => 'DUPONT Jean', 'montant' => 120000, 'date' => '2024-01-15', 'remise' => 12000, 'montant_final' => 108000, 'produit' => 'Ordinateur Portable'],
        ['id' => 2, 'client_id' => 2, 'client_nom' => 'SARL Tech', 'montant' => 45000, 'date' => '2024-01-16', 'remise' => 0, 'montant_final' => 45000, 'produit' => 'Imprimante'],
        ['id' => 3, 'client_id' => 1, 'client_nom' => 'DUPONT Jean', 'montant' => 75000, 'date' => '2024-01-17', 'remise' => 3750, 'montant_final' => 71250, 'produit' => 'Tablette']
    ];
}

if (!isset($_SESSION['employes'])) {
    $_SESSION['employes'] = [
        ['id' => 1, 'nom' => 'NDIAYE', 'prenom' => 'Moussa', 'service' => 'Commercial', 'responsable' => true, 'email' => 'm.ndiaye@entreprise.sn', 'salaire' => 350000, 'date_embauche' => '2023-06-01'],
        ['id' => 2, 'nom' => 'SECK', 'prenom' => 'Fatou', 'service' => 'Comptabilité', 'responsable' => false, 'email' => 'f.seck@entreprise.sn', 'salaire' => 280000, 'date_embauche' => '2023-09-15'],
        ['id' => 3, 'nom' => 'FALL', 'prenom' => 'Ibrahima', 'service' => 'Logistique', 'responsable' => true, 'email' => 'i.fall@entreprise.sn', 'salaire' => 320000, 'date_embauche' => '2023-11-01']
    ];
}

// Fonction de calcul de remise
function calculerRemise($montant) {
    if ($montant >= 100000) {
        return $montant * 0.10;
    } elseif ($montant >= 50000) {
        return $montant * 0.05;
    }
    return 0;
}

// Fonction de vérification d'authentification
function verifierAuthentification() {
    if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
        header('Location: login.php');
        exit();
    }
}

// Fonction pour générer un ID unique
function genererID($tableau) {
    if (empty($tableau)) return 1;
    $ids = array_column($tableau, 'id');
    return max($ids) + 1;
}

// Fonction pour formater les montants
function formatMontant($montant) {
    return number_format($montant, 0, ',', ' ') . ' ' . CURRENCY;
}

// Fonction pour obtenir le nom complet du client
function getClientName($client_id) {
    global $_SESSION;
    foreach ($_SESSION['clients'] as $client) {
        if ($client['id'] == $client_id) {
            return trim($client['nom'] . ' ' . $client['prenom']);
        }
    }
    return 'Client inconnu';
}
?>