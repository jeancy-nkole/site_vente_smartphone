<?php
session_start();

// Vérification basique de la connexion à la base
include 'BdConfig.php';
if ($conn === null) {
    // Log l'erreur mais ne bloque pas l'affichage du site
    error_log("Connexion DB échouée dans header.php");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Nkole Shop - Votre boutique de smartphones à Kikwit. N'kôlé Shop offre iPhone, Samsung, Tecno, Itel, Infinix. Livraison rapide, prix compétitifs.">
    <title>N'kolé Shop - Vente Smartphones à Kikwit</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="header-principal">
        <div class="conteneur-header">
            <div class="logo">
                <div class="logo-icon">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <div class="logo-text">
                    <h1>N'kôlé Shop</h1>
                    <p>Votre boutique de smartphones</p>
                </div>
            </div>
            
            <nav class="navigation-desktop">
                <ul>
                    <li><a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'actif' : ''; ?>"><i class="fas fa-home"></i> Accueil</a></li>
                    <li><a href="articles.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'articles.php' ? 'actif' : ''; ?>"><i class="fas fa-mobile-alt"></i> Smartphones</a></li>
                    <li><a href="commande.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'commande.php' ? 'actif' : ''; ?>"><i class="fas fa-shopping-cart"></i> Commander</a></li>
                    <?php if(isset($_SESSION['admin_connecte']) && $_SESSION['admin_connecte'] === true): ?>
                        <li><a href="admin.php"><i class="fas fa-user-cog"></i> Admin</a></li>
                        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
            
            <button class="bouton-menu-mobile" id="boutonMenuMobile">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
        
        <nav class="navigation-mobile" id="menuMobile">
            <div class="mobile-header">
                <div class="logo-mobile">
                    <i class="fas fa-mobile-alt"></i>
                    <span>N'kôlé Shop</span>
                </div>
                <button class="bouton-fermer" id="boutonFermerMenu">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <ul>
                <li><a href="index.php"><i class="fas fa-home"></i> Accueil</a></li>
                <li><a href="articles.php"><i class="fas fa-mobile-alt"></i> Smartphones</a></li>
                <li><a href="commande.php"><i class="fas fa-shopping-cart"></i> Commander</a></li>
                <?php if(isset($_SESSION['admin_connecte']) && $_SESSION['admin_connecte'] === true): ?>
                    <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>
    
    <main class="conteneur-principal">