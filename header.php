<?php
// Ce fichier est inclus dans toutes les pages après authentification
$current_page = basename($_SERVER['PHP_SELF']);
?>
<header>
    <nav class="navbar">
        <div class="navbar-brand">
            <h2><i class="fas fa-chart-line"></i> <?php echo APP_NAME; ?></h2>
        </div>
        <ul class="navbar-nav">
            <li>
                <a href="dashboard.php" class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt"></i> Tableau de bord
                </a>
            </li>
            <li>
                <a href="clients.php" class="<?php echo $current_page == 'clients.php' ? 'active' : ''; ?>">
                    <i class="fas fa-users"></i> Clients
                </a>
            </li>
            <li>
                <a href="ventes.php" class="<?php echo $current_page == 'ventes.php' ? 'active' : ''; ?>">
                    <i class="fas fa-shopping-cart"></i> Ventes
                </a>
            </li>
            <li>
                <a href="employes.php" class="<?php echo $current_page == 'employes.php' ? 'active' : ''; ?>">
                    <i class="fas fa-briefcase"></i> Employés
                </a>
            </li>
            <li>
                <a href="statistiques.php" class="<?php echo $current_page == 'statistiques.php' ? 'active' : ''; ?>">
                    <i class="fas fa-chart-bar"></i> Statistiques
                </a>
            </li>
            <li>
                <a href="logout.php" class="logout">
                    <i class="fas fa-sign-out-alt"></i> Déconnexion
                </a>
            </li>
        </ul>
        <div class="user-info">
            <i class="fas fa-user-circle"></i>
            <span><?php echo htmlspecialchars($_SESSION['username']); ?></span>
        </div>
    </nav>
</header>