<?php 
/**
 * PAGE DE GESTION DES PRODUITS - INTERFACE ADMINISTRATEUR
 */

// Inclusion de l'en-tête et de la configuration de la base de données
include 'header.php';
include 'BdConfig.php';

/**
 * VÉRIFICATION DE LA CONNEXION ADMINISTRATEUR
 */
if (!isset($_SESSION['admin_connecte']) || $_SESSION['admin_connecte'] !== true) {
    header('Location: login.php');
    exit;
}

// Initialisation des variables pour les messages utilisateur
$message = '';
$erreur = '';

// Vérification de la connexion à la base de données
if ($conn === null) {
    $erreur = "Erreur de connexion à la base de données. Impossible de gérer les produits.";
} else {
    /**
     * CONFIGURATION DU DOSSIER D'UPLOAD D'IMAGES
     */
    $dossier_upload = 'uploads/';
    if (!is_dir($dossier_upload)) {
        mkdir($dossier_upload, 0777, true);
    }

    /**
     * TRAITEMENT DES ACTIONS SUR LES PRODUITS (SUPPRESSION)
     */
    if (isset($_GET['action'])) {
        $action = $_GET['action'];
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        
        try {
            if ($action == 'supprimer' && $id > 0) {
                $stmt = $conn->prepare("SELECT image FROM produits WHERE id = ?");
                $stmt->execute([$id]);
                $produit = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($produit && !empty($produit['image']) && file_exists($produit['image'])) {
                    unlink($produit['image']);
                }
                
                $stmt = $conn->prepare("DELETE FROM produits WHERE id = ?");
                $stmt->execute([$id]);
                $message = "Produit supprimé avec succès.";
            }
        } catch (PDOException $e) {
            $erreur = "Erreur lors de la suppression : " . $e->getMessage();
            error_log("Erreur PDO dans gestionProduits.php (suppression): " . $e->getMessage());
        }
    }

    /**
     * TRAITEMENT DU FORMULAIRE D'AJOUT/MODIFICATION DE PRODUIT
     */
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $marque = $_POST['marque'];
        $model = $_POST['model'];
        $version = $_POST['version'];
        $description = $_POST['description'];
        $prix = (float)$_POST['prix'];
        $stock = (int)$_POST['stock'];
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

        /**
         * GESTION DE L'UPLOAD D'IMAGE
         */
        $nom_image = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $fichier = $_FILES['image'];
            $extension = strtolower(pathinfo($fichier['name'], PATHINFO_EXTENSION));
            $extensions_autorisees = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            
            if (in_array($extension, $extensions_autorisees)) {
                $nom_unique = uniqid() . '_' . time() . '.' . $extension;
                $chemin_image = $dossier_upload . $nom_unique;
                
                if (move_uploaded_file($fichier['tmp_name'], $chemin_image)) {
                    $nom_image = $chemin_image;
                    
                    if ($id > 0) {
                        $stmt = $conn->prepare("SELECT image FROM produits WHERE id = ?");
                        $stmt->execute([$id]);
                        $ancien_produit = $stmt->fetch(PDO::FETCH_ASSOC);
                        
                        if ($ancien_produit && !empty($ancien_produit['image']) && file_exists($ancien_produit['image'])) {
                            unlink($ancien_produit['image']);
                        }
                    }
                } else {
                    $erreur = "Erreur lors de l'upload de l'image.";
                }
            } else {
                $erreur = "Format d'image non supporté. Formats autorisés: JPG, JPEG, PNG, GIF, WEBP.";
            }
        }
        
        if (empty($marque) || empty($model) || empty($prix)) {
            $erreur = "Les champs marque, model et prix sont obligatoires.";
        } else {
            try {
                if ($id > 0) {
                    if (!empty($nom_image)) {
                        $stmt = $conn->prepare("UPDATE produits SET marque = ?, model = ?, version = ?, description = ?, prix = ?, stock = ?, image = ? WHERE id = ?");
                        $stmt->execute([$marque, $model, $version, $description, $prix, $stock, $nom_image, $id]);
                    } else {
                        $stmt = $conn->prepare("UPDATE produits SET marque = ?, model = ?, version = ?, description = ?, prix = ?, stock = ? WHERE id = ?");
                        $stmt->execute([$marque, $model, $version, $description, $prix, $stock, $id]);
                    }
                    $message = "Produit modifié avec succès.";
                } else {
                    $stmt = $conn->prepare("INSERT INTO produits (marque, model, version, description, prix, stock, image) VALUES (?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$marque, $model, $version, $description, $prix, $stock, $nom_image]);
                    $message = "Produit ajouté avec succès.";
                }
            } catch (PDOException $e) {
                $erreur = "Erreur lors de l'opération : " . $e->getMessage();
                error_log("Erreur PDO dans gestionProduits.php (ajout/modif): " . $e->getMessage());
            }
        }
    }

    /**
     * RÉCUPÉRATION DES PRODUITS POUR L'AFFICHAGE DANS LA LISTE
     */
    try {
        $stmt = $conn->query("SELECT * FROM produits ORDER BY marque, model");
        $produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $erreur = "Erreur lors du chargement des produits : " . $e->getMessage();
        error_log("Erreur PDO dans gestionProduits.php (récupération): " . $e->getMessage());
    }

    /**
     * RÉCUPÉRATION DES DONNÉES D'UN PRODUIT POUR MODIFICATION
     */
    $produit_a_modifier = null;
    if (isset($_GET['modifier'])) {
        $id_modifier = (int)$_GET['modifier'];
        try {
            $stmt = $conn->prepare("SELECT * FROM produits WHERE id = ?");
            $stmt->execute([$id_modifier]);
            $produit_a_modifier = $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $erreur = "Erreur lors du chargement du produit : " . $e->getMessage();
            error_log("Erreur PDO dans gestionProduits.php (modification): " . $e->getMessage());
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Produits - N'kôlé Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .page-gestion-produits {
            padding: 40px 20px;
        }
        
        .titre-page {
            text-align: center;
            color: var(--rose-principal);
            margin-bottom: 30px;
            font-size: 2.5rem;
        }
        
        .section-formulaire, .section-liste {
            background: linear-gradient(135deg, var(--noir-clair), var(--gris-fonce));
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }
        
        .sous-titre-section {
            color: var(--or);
            margin-bottom: 20px;
            font-size: 1.5rem;
            border-bottom: 2px solid var(--or);
            padding-bottom: 10px;
        }
        
        .grille-formulaire {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .groupe-formulaire {
            margin-bottom: 20px;
        }
        
        .groupe-formulaire.pleine-largeur {
            grid-column: 1 / -1;
        }
        
        .groupe-formulaire label {
            display: block;
            margin-bottom: 8px;
            color: var(--texte-clair);
            font-weight: 500;
        }
        
        .groupe-formulaire input, .groupe-formulaire textarea, .groupe-formulaire select {
            width: 100%;
            padding: 12px 15px;
            background-color: var(--noir);
            border: 1px solid var(--gris);
            border-radius: 8px;
            color: var(--texte-clair);
            font-size: 1rem;
            transition: border-color 0.3s;
        }
        
        .groupe-formulaire input:focus, .groupe-formulaire textarea:focus, .groupe-formulaire select:focus {
            border-color: var(--rose-principal);
            outline: none;
        }
        
        .groupe-formulaire input[type="file"] {
            padding: 10px;
        }
        
        .bouton-submit {
            padding: 12px 25px;
            background: linear-gradient(135deg, var(--rose-principal), var(--rose-fonce));
            color: var(--texte-clair);
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .bouton-submit:hover {
            background: linear-gradient(135deg, var(--rose-fonce), var(--rose-principal));
        }
        
        .bouton-annuler {
            padding: 12px 25px;
            background-color: var(--gris);
            color: var(--texte-clair);
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            margin-left: 10px;
            text-decoration: none;
            display: inline-block;
        }
        
        .bouton-annuler:hover {
            background-color: var(--gris-clair);
        }
        
        .grille-produits {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }
        
        .carte-produit {
            background-color: var(--noir);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        .image-produit {
            height: 200px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: var(--noir-clair);
        }
        
        .image-produit img {
            max-width: 100%;
            max-height: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
        }
        
        .details-produit {
            padding: 15px;
        }
        
        .details-produit h3 {
            color: var(--texte-clair);
            margin-bottom: 10px;
            font-size: 1.2rem;
        }
        
        .details-produit p {
            color: var(--texte-gris);
            margin-bottom: 5px;
        }
        
        .prix-produit {
            color: var(--or);
            font-weight: bold;
            font-size: 1.1rem;
        }
        
        .actions-produit {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        
        .bouton-action {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        
        .bouton-modifier {
            background-color: #2196f3;
            color: white;
        }
        
        .bouton-modifier:hover {
            background-color: #1976d2;
        }
        
        .bouton-supprimer {
            background-color: #f44336;
            color: white;
        }
        
        .bouton-supprimer:hover {
            background-color: #d32f2f;
        }
        
        .message {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .message-succes {
            background-color: rgba(76, 175, 80, 0.2);
            color: #4caf50;
            border: 1px solid #4caf50;
        }
        
        .message-erreur {
            background-color: rgba(244, 67, 54, 0.2);
            color: #f44336;
            border: 1px solid #f44336;
        }
        
        .liens-nav {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 30px;
        }
        
        .lien-nav {
            display: inline-block;
            padding: 10px 20px;
            background: linear-gradient(135deg, var(--bleu-ciel), var(--bleu-fonce));
            color: var(--texte-clair);
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: all 0.3s;
        }
        
        .lien-nav:hover {
            background: linear-gradient(135deg, var(--bleu-fonce), var(--bleu-ciel));
            transform: translateY(-2px);
        }
        
        .apercu-image {
            max-width: 200px;
            max-height: 150px;
            margin-top: 10px;
            border-radius: 5px;
            display: none;
        }
        
        @media (max-width: 768px) {
            .grille-formulaire {
                grid-template-columns: 1fr;
            }
            
            .grille-produits {
                grid-template-columns: 1fr;
            }
            
            .actions-produit {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    
    <div class="page-gestion-produits">
        <h1 class="titre-page">Gestion des produits</h1>
        
        <?php if (!empty($message)): ?>
            <div class="message message-succes"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if (!empty($erreur)): ?>
            <div class="message message-erreur"><?php echo $erreur; ?></div>
        <?php endif; ?>
        
        <div class="section-formulaire">
            <h2 class="sous-titre-section">
                <?php echo $produit_a_modifier ? 'Modifier le produit' : 'Ajouter un nouveau produit'; ?>
            </h2>
            
            <form method="POST" action="gestionProduits.php" enctype="multipart/form-data">
                <?php if ($produit_a_modifier): ?>
                    <input type="hidden" name="id" value="<?php echo $produit_a_modifier['id']; ?>">
                <?php endif; ?>
                
                <div class="grille-formulaire">
                    <div class="groupe-formulaire">
                        <label for="marque">Marque</label>
                        <select id="marque" name="marque" required>
                            <option value="">Sélectionnez une marque</option>
                            <option value="iPhone" <?php echo ($produit_a_modifier && $produit_a_modifier['marque'] == 'iPhone') ? 'selected' : ''; ?>>iPhone</option>
                            <option value="Samsung" <?php echo ($produit_a_modifier && $produit_a_modifier['marque'] == 'Samsung') ? 'selected' : ''; ?>>Samsung</option>
                            <option value="Huawei" <?php echo ($produit_a_modifier && $produit_a_modifier['marque'] == 'Huawei') ? 'selected' : ''; ?>>Huawei</option>
                            <option value="Tecno" <?php echo ($produit_a_modifier && $produit_a_modifier['marque'] == 'Tecno') ? 'selected' : ''; ?>>Tecno</option>
                            <option value="Itel" <?php echo ($produit_a_modifier && $produit_a_modifier['marque'] == 'Itel') ? 'selected' : ''; ?>>Itel</option>
                            <option value="Infinix" <?php echo ($produit_a_modifier && $produit_a_modifier['marque'] == 'Infinix') ? 'selected' : ''; ?>>Infinix</option>
                        </select>
                    </div>
                    
                    <div class="groupe-formulaire">
                        <label for="model">Model</label>
                        <input type="text" id="model" name="model" 
                               value="<?php echo $produit_a_modifier ? htmlspecialchars($produit_a_modifier['model'], ENT_QUOTES, 'UTF-8') : ''; ?>" 
                               required>
                    </div>
                    
                    <div class="groupe-formulaire">
                        <label for="version">Version</label>
                        <input type="text" id="version" name="version" 
                               value="<?php echo $produit_a_modifier ? htmlspecialchars($produit_a_modifier['version'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                    </div>
                    
                    <div class="groupe-formulaire">
                        <label for="prix">Prix (FC)</label>
                        <input type="number" id="prix" name="prix" step="0.01" 
                               value="<?php echo $produit_a_modifier ? $produit_a_modifier['prix'] : ''; ?>" 
                               required>
                    </div>
                    
                    <div class="groupe-formulaire">
                        <label for="stock">Stock</label>
                        <input type="number" id="stock" name="stock" 
                               value="<?php echo $produit_a_modifier ? $produit_a_modifier['stock'] : '0'; ?>">
                    </div>
                    
                    <div class="groupe-formulaire">
                        <label for="image">Image du produit</label>
                        <input type="file" id="image" name="image" accept="image/*">
                        <small>Formats acceptés: JPG, JPEG, PNG, GIF, WEBP</small>
                        
                        <?php if ($produit_a_modifier && !empty($produit_a_modifier['image'])): ?>
                            <div style="margin-top: 10px;">
                                <p>Image actuelle:</p>
                                <img src="<?php echo $produit_a_modifier['image']; ?>" alt="Image actuelle" style="max-width: 200px; max-height: 150px; border-radius: 5px;">
                            </div>
                        <?php endif; ?>
                        
                        <img id="apercu-image" class="apercu-image" src="#" alt="Aperçu de l'image">
                    </div>
                    
                    <div class="groupe-formulaire pleine-largeur">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="4"><?php echo $produit_a_modifier ? htmlspecialchars($produit_a_modifier['description'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                    </div>
                </div>
                
                <button type="submit" class="bouton-submit">
                    <?php echo $produit_a_modifier ? 'Modifier le produit' : 'Ajouter le produit'; ?>
                </button>
                
                <?php if ($produit_a_modifier): ?>
                    <a href="gestionProduits.php" class="bouton-annuler">Annuler</a>
                <?php endif; ?>
            </form>
        </div>
        
        <div class="section-liste">
            <h2 class="sous-titre-section">Liste des produits</h2>
            
            <?php if (count($produits) > 0): ?>
                <div class="grille-produits">
                    <?php foreach ($produits as $produit): ?>
                        <div class="carte-produit">
                            <div class="image-produit">
                                <?php if (!empty($produit['image'])): ?>
                                    <img src="<?php echo $produit['image']; ?>" alt="<?php echo htmlspecialchars($produit['marque'] . ' ' . $produit['model'], ENT_QUOTES, 'UTF-8'); ?>">
                                <?php else: ?>
                                    <img src="https://via.placeholder.com/300x200/1e1e1e/616161?text=<?php echo urlencode($produit['marque']); ?>" alt="<?php echo htmlspecialchars($produit['marque'] . ' ' . $produit['model'], ENT_QUOTES, 'UTF-8'); ?>">
                                <?php endif; ?>
                            </div>
                            <div class="details-produit">
                                <h3><?php echo htmlspecialchars($produit['marque'] . ' ' . $produit['model'], ENT_QUOTES, 'UTF-8'); ?></h3>
                                <?php if (!empty($produit['version'])): ?>
                                    <p><?php echo htmlspecialchars($produit['version'], ENT_QUOTES, 'UTF-8'); ?></p>
                                <?php endif; ?>
                                <p class="prix-produit"><?php echo number_format($produit['prix'], 0, ',', ' '); ?> FC</p>
                                <p>Stock: <?php echo $produit['stock']; ?></p>
                                <div class="actions-produit">
                                    <a href="gestionProduits.php?modifier=<?php echo $produit['id']; ?>" class="bouton-action bouton-modifier">Modifier</a>
                                    <a href="gestionProduits.php?action=supprimer&id=<?php echo $produit['id']; ?>" 
                                       class="bouton-action bouton-supprimer" 
                                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?')">Supprimer</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p>Aucun produit enregistré pour le moment.</p>
            <?php endif; ?>
        </div>
        
        <div class="liens-nav">
            <a href="admin.php" class="lien-nav">Retour à l'administration</a>
            <a href="ajoutAdmin.php" class="lien-nav">Ajouter un administrateur</a>
        </div>
    </div>
    
    <script>
    document.getElementById('image').addEventListener('change', function(e) {
        const apercu = document.getElementById('apercu-image');
        const file = e.target.files[0];
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                apercu.src = e.target.result;
                apercu.style.display = 'block';
            }
            reader.readAsDataURL(file);
        } else {
            apercu.style.display = 'none';
        }
    });
    </script>
    
    <?php include 'footer.php'; ?>
</body>
</html>