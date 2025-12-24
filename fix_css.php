<?php
// Script pour résoudre les problèmes CSS
$base_dir = __DIR__;

// 1. Créer le dossier css s'il n'existe pas
if (!is_dir($base_dir . '/css')) {
    mkdir($base_dir . '/css', 0777, true);
    echo "<p>Dossier css créé</p>";
}

// 2. Créer le fichier style.css
$css_content = '/* CSS FONCTIONNEL */
body { font-family: Arial, sans-serif; background: #f0f0f0; }
.login-body { 
    display: flex; justify-content: center; align-items: center; 
    min-height: 100vh; background: linear-gradient(135deg, #2c3e50, #3498db); 
}
.login-container { 
    background: white; padding: 30px; border-radius: 10px; 
    width: 90%; max-width: 400px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); 
}
.btn { padding: 10px 20px; background: #3498db; color: white; 
    border: none; border-radius: 5px; cursor: pointer; }
.error { background: #ffeaea; color: #c00; padding: 10px; border-radius: 5px; }
.navbar { background: #2c3e50; color: white; padding: 15px; }
';

file_put_contents($base_dir . '/css/style.css', $css_content);

// 3. Tester l'accès
echo "<h1>CSS réparé !</h1>";
echo "<p>Le fichier a été créé ici : " . $base_dir . "/css/style.css</p>";

// 4. Lien de test
echo '<p><a href="login.php">Aller à la page de connexion</a></p>';
echo '<p><a href="' . $base_dir . '/css/style.css" target="_blank">Voir le fichier CSS</a></p>';

// 5. Afficher un test
echo '<link rel="stylesheet" href="css/style.css">';
echo '<div class="login-container">';
echo '<h2>Test CSS</h2>';
echo '<p>Si ce cadre est blanc avec ombre, ça fonctionne !</p>';
echo '<button class="btn">Bouton test</button>';
echo '</div>';
?>