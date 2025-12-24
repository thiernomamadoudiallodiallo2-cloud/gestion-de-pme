<footer class="footer">
    <div class="container">
        <p>&copy; <?php echo date('Y'); ?> - <?php echo APP_NAME; ?> | Système de gestion commerciale</p>
        <p class="footer-info">
            <i class="fas fa-graduation-cap"></i> Projet académique - ISM-THIES | 
            <i class="fas fa-code"></i> PHP/HTML/CSS | 
            <i class="fas fa-users"></i> Gestion PME
        </p>
        <p style="font-size: 0.8rem; margin-top: 0.5rem;">
            <i class="fas fa-clock"></i> Connecté depuis: 
            <?php 
            if (isset($_SESSION['login_time'])) {
                $temps_connecte = time() - $_SESSION['login_time'];
                echo gmdate("H:i:s", $temps_connecte);
            }
            ?>
        </p>
    </div>
</footer>