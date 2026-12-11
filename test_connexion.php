<?php
/**
 * FICHIER DE TEST DE CONNEXION - À SUPPRIMER APRÈS USAGE
 */

// $servername = "sql202.infinityfree.com";
// $username = "if0_40146600";
// $password = "ZgCZF3PFBz";
// $dbname = "if0_40146600_nkoleshopbd";

$servername = "localhost";  // Serveur de la base de données (généralement localhost en développement)
$username = "root";         // Nom d'utilisateur MySQL (root par défaut)
$password = "";             // Mot de passe MySQL (vide par défaut dans XAMPP/WAMP)
$dbname = "nkole_shop";     // Nom de la base de données

echo "<h2>Test de connexion à la base de données</h2>";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<p style='color: green;'>✅ Connexion réussie à la base de données!</p>";
    
    // Tester les tables
    $tables = ['administrateurs', 'produits', 'commandes'];
    foreach ($tables as $table) {
        $stmt = $conn->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            echo "<p style='color: green;'>✅ Table '$table' existe</p>";
        } else {
            echo "<p style='color: orange;'>⚠ Table '$table' n'existe pas</p>";
        }
    }
    
} catch(PDOException $e) {
    echo "<p style='color: red;'>❌ Erreur de connexion: " . $e->getMessage() . "</p>";
    echo "<p>Détails techniques:</p>";
    echo "<ul>";
    echo "<li>Serveur: $servername</li>";
    echo "<li>Base: $dbname</li>";
    echo "<li>Utilisateur: $username</li>";
    echo "</ul>";
}
?>