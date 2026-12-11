<?php
/**
 * PAGE DE COMMANDE - GESTION DES COMMANDES CLIENTS
 */

// Inclusion des fichiers nécessaires
include 'header.php';
include 'BdConfig.php';

// Initialisation des variables
$msg_commande = '';
$produit_id = isset($_GET['produit']) ? (int)$_GET['produit'] : 0;
$produit_details = null;

// Vérification de la connexion à la base de données
if ($conn === null) {
    $msg_commande = "<div class='message erreur'>Erreur de connexion à la base de données. Veuillez réessayer plus tard.</div>";
} else {
    if ($produit_id > 0) {
        try {
            $stmt = $conn->prepare("SELECT * FROM produits WHERE id = ?");
            $stmt->execute([$produit_id]);
            $produit_details = $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $msg_commande = "<div class='message erreur'>Erreur lors du chargement du produit.</div>";
            error_log("Erreur PDO dans commande.php (produit): " . $e->getMessage());
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nom_client = htmlspecialchars($_POST['nom_client']);
        $telephone = htmlspecialchars($_POST['telephone']);
        $adresse = htmlspecialchars($_POST['adresse']);
        $produits = isset($_POST['produits']) ? $_POST['produits'] : [];
        $quantites = isset($_POST['quantites']) ? $_POST['quantites'] : [];
        
        if (!empty($nom_client) && !empty($telephone) && !empty($adresse)) {
            $details_commande = [];
            $total_commande = 0;
            
            foreach ($produits as $index => $produit_id) {
                if (!empty($produit_id) && isset($quantites[$index]) && $quantites[$index] > 0) {
                    try {
                        $stmt = $conn->prepare("SELECT * FROM produits WHERE id = ?");
                        $stmt->execute([$produit_id]);
                        $produit = $stmt->fetch(PDO::FETCH_ASSOC);
                        
                        if ($produit) {
                            $quantite = (int)$quantites[$index];
                            $sous_total = $produit['prix'] * $quantite;
                            $total_commande += $sous_total;
                            
                            $details_commande[] = [
                                'produit' => $produit,
                                'quantite' => $quantite,
                                'sous_total' => $sous_total
                            ];
                        }
                    } catch (PDOException $e) {
                        error_log("Erreur PDO dans commande.php (boucle produits): " . $e->getMessage());
                    }
                }
            }
            
            if ($total_commande > 0) {
                $details_text = "";
                foreach ($details_commande as $detail) {
                    $details_text .= $detail['quantite'] . " x " . $detail['produit']['marque'] . " " . 
                                   $detail['produit']['model'] . " (" . number_format($detail['sous_total'], 0, ',', ' ') . " FC)\n";
                }
                
                try {
                    $stmt = $conn->prepare("INSERT INTO commandes (nom_client, telephone, adresse, produits_commande, total) VALUES (?, ?, ?, ?, ?)");
                    
                    if ($stmt->execute([$nom_client, $telephone, $adresse, $details_text, $total_commande])) {
                        $msg_commande = "<div class='message succes'>Votre commande a été passée avec succès ! Total: " . number_format($total_commande, 0, ',', ' ') . " FC</div>";
                        echo "<script>document.getElementById('form-commande').reset();</script>";
                    } else {
                        $msg_commande = "<div class='message erreur'>Erreur lors de l'enregistrement de la commande. Veuillez réessayer.</div>";
                    }
                } catch (PDOException $e) {
                    $msg_commande = "<div class='message erreur'>Erreur lors de l'enregistrement. Veuillez réessayer.</div>";
                    error_log("Erreur PDO dans commande.php (insert): " . $e->getMessage());
                }
            } else {
                $msg_commande = "<div class='message erreur'>Veuillez sélectionner au moins un produit.</div>";
            }
        } else {
            $msg_commande = "<div class='message erreur'>Veuillez remplir tous les champs obligatoires.</div>";
        }
    }
}
?>

<link rel="stylesheet" href="commande.css">

<section class="page-commande">
    <div class="conteneur-page">
        <div class="Titre">
            <h1 class="titre-page">Passer une commande</h1>
        </div>
        
        <?php echo $msg_commande; ?>
        
        <div class="conteneur-formulaire-commande">
            <form action="commande.php" method="POST" id="form-commande">
                <div class="section-formulaire">
                    <h2>Informations personnelles</h2>
                    <div class="grille-champs">
                        <div class="groupe-champ">
                            <label for="nom_client">Nom complet</label>
                            <input type="text" id="nom_client" name="nom_client" required>
                        </div>
                        <div class="groupe-champ">
                            <label for="telephone">Téléphone</label>
                            <input type="text" id="telephone" name="telephone" required>
                        </div>
                        <div class="groupe-champ plein-largeur">
                            <label for="adresse">Adresse de livraison</label>
                            <textarea id="adresse" name="adresse" rows="3" required></textarea>
                        </div>
                    </div>
                </div>
                
                <div class="section-formulaire">
                    <h2>Sélection des produits</h2>
                    
                    <?php if ($produit_details): ?>
                    <div class="produit-preselectionne">
                        <h3>Produit sélectionné :</h3>
                        <div class="carte-produit-selection">
                            <div class="image-produit-selection">
                                <?php if (!empty($produit_details['image'])): ?>
                                    <img src="<?php echo $produit_details['image']; ?>" alt="<?php echo htmlspecialchars($produit_details['marque'] . ' ' . $produit_details['model'], ENT_QUOTES, 'UTF-8'); ?>">
                                <?php else: ?>
                                    <img src="https://via.placeholder.com/100x100/1e1e1e/616161?text=<?php echo urlencode($produit_details['marque']); ?>" alt="<?php echo htmlspecialchars($produit_details['marque'] . ' ' . $produit_details['model'], ENT_QUOTES, 'UTF-8'); ?>">
                                <?php endif; ?>
                            </div>
                            <div class="details-produit-selection">
                                <h4><?php echo htmlspecialchars($produit_details['marque'] . ' ' . $produit_details['model'], ENT_QUOTES, 'UTF-8'); ?></h4>
                                <p class="prix-produit-selection"><?php echo number_format($produit_details['prix'], 0, ',', ' '); ?> FC</p>
                            </div>
                            <div class="quantite-produit-selection">
                                <label for="quantite_<?php echo $produit_details['id']; ?>">Quantité:</label>
                                <input type="number" id="quantite_<?php echo $produit_details['id']; ?>" name="quantites[]" value="1" min="1" max="<?php echo $produit_details['stock']; ?>">
                                <input type="hidden" name="produits[]" value="<?php echo $produit_details['id']; ?>">
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <div class="liste-produits-commande">
                        <h3>Ou choisissez parmi tous nos produits :</h3>
                        <div class="produits-disponibles">
                            <?php
                            if ($conn !== null) {
                                try {
                                    $stmt = $conn->query("SELECT * FROM produits WHERE stock > 0 ORDER BY marque, model");
                                    $produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                    
                                    if (count($produits) > 0) {
                                        foreach ($produits as $produit) {
                                            if ($produit_details && $produit['id'] == $produit_details['id']) {
                                                continue;
                                            }
                                            
                                            echo '<div class="carte-produit-commande">';
                                            echo '<div class="selection-produit">';
                                            echo '<input type="checkbox" id="produit_' . $produit['id'] . '" name="produits[]" value="' . $produit['id'] . '" class="checkbox-produit">';
                                            echo '<label for="produit_' . $produit['id'] . '">';
                                            echo '</div>';
                                            echo '<div class="image-produit-commande">';
                                            if (!empty($produit['image'])) {
                                                echo '<img src="' . $produit['image'] . '" alt="' . htmlspecialchars($produit['marque'] . ' ' . $produit['model'], ENT_QUOTES, 'UTF-8') . '">';
                                            } else {
                                                echo '<img src="https://via.placeholder.com/80x80/1e1e1e/616161?text=' . urlencode($produit['marque']) . '" alt="' . htmlspecialchars($produit['marque'] . ' ' . $produit['model'], ENT_QUOTES, 'UTF-8') . '">';
                                            }
                                            echo '</div>';
                                            echo '<div class="details-produit-commande">';
                                            echo '<h4>' . htmlspecialchars($produit['marque'] . ' ' . $produit['model'], ENT_QUOTES, 'UTF-8') . '</h4>';
                                            if (!empty($produit['version'])) {
                                                echo '<p class="version-commande">' . htmlspecialchars($produit['version'], ENT_QUOTES, 'UTF-8') . '</p>';
                                            }
                                            echo '<p class="prix-produit-commande">' . number_format($produit['prix'], 0, ',', ' ') . ' FC</p>';
                                            echo '</div>';
                                            echo '<div class="quantite-produit-commande">';
                                            echo '<label for="quantite_' . $produit['id'] . '">Quantité:</label>';
                                            echo '<input type="number" id="quantite_' . $produit['id'] . '" name="quantites[]" value="0" min="0" max="' . $produit['stock'] . '" class="input-quantite" disabled>';
                                            echo '</div>';
                                            echo '</label>';
                                            echo '</div>';
                                        }
                                    } else {
                                        echo '<p class="aucun-produit-message">Aucun produit disponible pour le moment.</p>';
                                    }
                                } catch (PDOException $e) {
                                    echo '<p class="erreur-chargement">Erreur lors du chargement des produits.</p>';
                                    error_log("Erreur PDO dans commande.php (liste produits): " . $e->getMessage());
                                }
                            } else {
                                echo '<p class="erreur-chargement">Erreur de connexion à la base de données.</p>';
                            }
                            ?>
                        </div>
                    </div>
                </div>
                
                <div class="section-resume">
                    <h2>Résumé de la commande</h2>
                    <div class="resume-commande">
                        <div class="ligne-resume">
                            <span>Sous-total:</span>
                            <span id="sous-total">0 FC</span>
                        </div>
                        <div class="ligne-resume">
                            <span>Frais de livraison:</span>
                            <span id="frais-livraison">1 000 FC</span>
                        </div>
                        <div class="ligne-resume total">
                            <span>Total:</span>
                            <span id="total-commande">1 000 FC</span>
                        </div>
                    </div>
                    
                    <button type="submit" class="bouton-valider-commande" onclick="return confirmerCommande()">Valider la commande</button>
                </div>
            </form>
        </div>
    </div>
</section>

<script>
const fraisLivraison = 1000;

document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('.checkbox-produit');
    const inputsQuantite = document.querySelectorAll('.input-quantite');
    
    checkboxes.forEach((checkbox, index) => {
        checkbox.addEventListener('change', function() {
            const inputQuantite = inputsQuantite[index];
            inputQuantite.disabled = !this.checked;
            
            if (!this.checked) {
                inputQuantite.value = 0;
            } else {
                inputQuantite.value = 1;
                inputQuantite.focus();
            }
            
            calculerTotal();
        });
    });
    
    inputsQuantite.forEach(input => {
        input.addEventListener('change', calculerTotal);
        input.addEventListener('input', calculerTotal);
    });
    
    document.querySelectorAll('.carte-produit-commande').forEach(carte => {
        carte.addEventListener('click', function(e) {
            if (e.target.type !== 'number' && e.target.tagName !== 'LABEL') {
                const checkbox = this.querySelector('.checkbox-produit');
                if (checkbox) {
                    checkbox.checked = !checkbox.checked;
                    checkbox.dispatchEvent(new Event('change'));
                }
            }
        });
    });
    
    function calculerTotal() {
        let sousTotal = 0;
        
        checkboxes.forEach((checkbox, index) => {
            if (checkbox.checked) {
                const inputQuantite = inputsQuantite[index];
                const quantite = parseInt(inputQuantite.value) || 0;
                
                const prixText = checkbox.closest('.carte-produit-commande').querySelector('.prix-produit-commande').textContent;
                const prix = parseInt(prixText.replace(/[^0-9]/g, '')) || 0;
                
                sousTotal += prix * quantite;
            }
        });
        
        const produitPreselectionne = document.querySelector('.carte-produit-selection');
        if (produitPreselectionne) {
            const inputQuantitePreselectionne = produitPreselectionne.querySelector('input[type="number"]');
            const prixTextPreselectionne = produitPreselectionne.querySelector('.prix-produit-selection').textContent;
            const quantitePreselectionne = parseInt(inputQuantitePreselectionne.value) || 0;
            const prixPreselectionne = parseInt(prixTextPreselectionne.replace(/[^0-9]/g, '')) || 0;
            
            sousTotal += prixPreselectionne * quantitePreselectionne;
        }
        
        document.getElementById('sous-total').textContent = sousTotal.toLocaleString() + ' FC';
        document.getElementById('frais-livraison').textContent = fraisLivraison.toLocaleString() + ' FC';
        document.getElementById('total-commande').textContent = (sousTotal + fraisLivraison).toLocaleString() + ' FC';
    }
    
    calculerTotal();
});

function confirmerCommande() {
    const sousTotal = parseInt(document.getElementById('sous-total').textContent.replace(/[^0-9]/g, '')) || 0;
    
    if (sousTotal === 0) {
        alert("Veuillez sélectionner au moins un produit avant de passer commande.");
        return false;
    }
    
    return confirm("Voulez-vous passer cette commande ?");
}
</script>

<?php
include 'footer.php';
?>