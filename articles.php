<?php
/**
 * PAGE DES ARTICLES - CATALOGUE DES PRODUITS
 */

// Inclusion de l'en-tête et de la configuration de la base de données
include 'header.php';
include 'BdConfig.php';
?>

<link rel="stylesheet" href="articles.css">

<section class="page-articles">
    <div class="conteneur-page">
        <h1 class="titre-page">Nos Smartphones</h1>
        <p class="sous-titre-page">Découvrez notre sélection de smartphones des meilleures marques</p>
        
        <div class="filtres-marques">
            <button class="bouton-filtre actif" data-marque="tous">Tous</button>
            <button class="bouton-filtre" data-marque="iPhone">iPhone</button>
            <button class="bouton-filtre" data-marque="Samsung">Samsung</button>
            <button class="bouton-filtre" data-marque="Huawei">Huawei</button>
            <button class="bouton-filtre" data-marque="Tecno">Tecno</button>
            <button class="bouton-filtre" data-marque="Itel">Itel</button>
            <button class="bouton-filtre" data-marque="Infinix">Infinix</button>
        </div>
        
        <div class="grille-articles">
            <?php
            // Vérification que la connexion à la base de données est établie
            if ($conn === null) {
                echo '<p class="erreur-chargement">Erreur de connexion à la base de données. Veuillez réessayer plus tard.</p>';
            } else {
                try {
                    $stmt = $conn->query("SELECT * FROM produits ORDER BY marque, model");
                    $produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    
                    if (count($produits) > 0) {
                        foreach ($produits as $produit) {
                            echo '<div class="carte-article" data-marque="' . htmlspecialchars($produit['marque'], ENT_QUOTES, 'UTF-8') . '">';
                            
                            echo '<div class="image-article">';
                            if (!empty($produit['image'])) {
                                echo '<img src="' . $produit['image'] . '" alt="' . htmlspecialchars($produit['marque'] . ' ' . $produit['model'], ENT_QUOTES, 'UTF-8') . '">';
                            } else {
                                echo '<img src="https://via.placeholder.com/300x300/1e1e1e/616161?text=' . urlencode($produit['marque']) . '" alt="' . htmlspecialchars($produit['marque'] . ' ' . $produit['model'], ENT_QUOTES, 'UTF-8') . '">';
                            }
                            echo '<span class="badge-marque">' . htmlspecialchars($produit['marque'], ENT_QUOTES, 'UTF-8') . '</span>';
                            echo '</div>';
                            
                            echo '<div class="details-article">';
                            echo '<h3>' . htmlspecialchars($produit['marque'] . ' ' . $produit['model'], ENT_QUOTES, 'UTF-8') . '</h3>';
                            
                            if (!empty($produit['version'])) {
                                echo '<p class="version-article">' . htmlspecialchars($produit['version'], ENT_QUOTES, 'UTF-8') . '</p>';
                            }
                            
                            if (!empty($produit['description'])) {
                                echo '<p class="description-article">' . htmlspecialchars($produit['description'], ENT_QUOTES, 'UTF-8') . '</p>';
                            }
                            
                            echo '<div class="infos-supplementaires">';
                            echo '<p class="prix-article">' . number_format($produit['prix'], 0, ',', ' ') . ' FC</p>';
                            echo '<p class="stock-article">Stock: ' . $produit['stock'] . '</p>';
                            echo '</div>';
                            
                            echo '<a href="commande.php?produit=' . $produit['id'] . '" class="bouton-acheter">Acheter maintenant</a>';
                            echo '</div>';
                            
                            echo '</div>';
                        }
                    } else {
                        echo '<p class="aucun-produit">Aucun produit disponible pour le moment.</p>';
                    }
                } catch (PDOException $e) {
                    echo '<p class="erreur-chargement">Erreur lors du chargement des produits.</p>';
                    // Log de l'erreur pour le débogage
                    error_log("Erreur PDO dans articles.php: " . $e->getMessage());
                }
            }
            ?>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const boutonsFiltre = document.querySelectorAll('.bouton-filtre');
    const cartesArticle = document.querySelectorAll('.carte-article');
    
    boutonsFiltre.forEach(bouton => {
        bouton.addEventListener('click', function() {
            boutonsFiltre.forEach(btn => btn.classList.remove('actif'));
            this.classList.add('actif');
            
            const marque = this.getAttribute('data-marque');
            
            cartesArticle.forEach(carte => {
                if (marque === 'tous' || carte.getAttribute('data-marque') === marque) {
                    carte.style.display = 'block';
                } else {
                    carte.style.display = 'none';
                }
            });
        });
    });
});
</script>

<?php
include 'footer.php';
?>