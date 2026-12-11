<?php 
/**
 * PAGE D'ADMINISTRATION - PANEL DE GESTION DES COMMANDES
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

// Initialisation des variables pour les messages
$message = '';
$erreur = '';

// Vérification de la connexion à la base de données
if ($conn === null) {
    $erreur = "Erreur de connexion à la base de données. Impossible d'afficher les commandes.";
} else {
    /**
     * TRAITEMENT DES ACTIONS SUR LES COMMANDES
     */
    if (isset($_GET['action'])) {
        $action = $_GET['action'];
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        
        try {
            if ($action == 'supprimer_commande' && $id > 0) {
                $stmt = $conn->prepare("DELETE FROM commandes WHERE id = ?");
                $stmt->execute([$id]);
                $message = "Commande supprimée avec succès.";
            } 
            elseif ($action == 'changer_statut' && $id > 0) {
                $nouveau_statut = $_GET['statut'];
                $stmt = $conn->prepare("UPDATE commandes SET statut = ? WHERE id = ?");
                $stmt->execute([$nouveau_statut, $id]);
                $message = "Statut de la commande mis à jour.";
            }
            elseif ($action == 'supprimer_admin' && $id > 0) {
                // Empêcher la suppression de l'admin actuellement connecté
                if ($id != $_SESSION['admin_id']) {
                    $stmt = $conn->prepare("DELETE FROM administrateurs WHERE id = ?");
                    $stmt->execute([$id]);
                    $message = "Administrateur supprimé avec succès.";
                } else {
                    $erreur = "Vous ne pouvez pas supprimer votre propre compte.";
                }
            }
        } catch (PDOException $e) {
            $erreur = "Erreur lors de l'opération : " . $e->getMessage();
            error_log("Erreur PDO dans admin.php: " . $e->getMessage());
        }
    }

    /**
     * RÉCUPÉRATION DES COMMANDES POUR L'AFFICHAGE
     */
    try {
        $stmt = $conn->query("SELECT * FROM commandes ORDER BY date_commande DESC");
        $commandes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Récupération de la liste des administrateurs
        $stmt_admin = $conn->query("SELECT id, nom_utilisateur, email, date_creation FROM administrateurs ORDER BY date_creation DESC");
        $administrateurs = $stmt_admin->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $erreur = "Erreur lors du chargement des commandes : " . $e->getMessage();
        error_log("Erreur PDO dans admin.php (récupération): " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - N'kôlé Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .page-admin {
            padding: 40px 20px;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .titre-admin {
            text-align: center;
            color: var(--rose-principal);
            margin-bottom: 40px;
            font-size: 2.5rem;
        }
        
        .section-admin {
            background: linear-gradient(135deg, var(--noir-clair), var(--gris-fonce));
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 40px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }
        
        .sous-titre-admin {
            color: var(--or);
            margin-bottom: 25px;
            font-size: 1.5rem;
            border-bottom: 2px solid var(--or);
            padding-bottom: 10px;
        }
        
        .tableau-commandes, .tableau-administrateurs {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        .tableau-commandes th, .tableau-administrateurs th {
            background-color: var(--noir);
            color: var(--rose-principal);
            padding: 15px;
            text-align: left;
            font-weight: 600;
            border-bottom: 2px solid var(--or);
        }
        
        .tableau-commandes td, .tableau-administrateurs td {
            padding: 12px 15px;
            border-bottom: 1px solid var(--gris);
            color: var(--texte-clair);
        }
        
        .tableau-commandes tr:hover, .tableau-administrateurs tr:hover {
            background-color: rgba(255, 255, 255, 0.05);
        }
        
        .colonne-nom { width: 15%; }
        .colonne-telephone { width: 10%; }
        .colonne-adresse { width: 15%; }
        .colonne-produits { width: 25%; }
        .colonne-total { width: 8%; }
        .colonne-date { width: 10%; }
        .colonne-statut { width: 10%; }
        .colonne-actions { width: 7%; }
        
        .colonne-id { width: 5%; }
        .colonne-nom-admin { width: 25%; }
        .colonne-email { width: 30%; }
        .colonne-date-admin { width: 25%; }
        .colonne-actions-admin { width: 15%; }
        
        .statut-select {
            padding: 6px 10px;
            background-color: var(--noir);
            color: var(--texte-clair);
            border: 1px solid var(--gris);
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }
        
        .statut-select:focus {
            border-color: var(--rose-principal);
            outline: none;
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
        
        .bouton-supprimer {
            background-color: #f44336;
            color: white;
        }
        
        .bouton-supprimer:hover {
            background-color: #d32f2f;
        }
        
        .badge-actuel {
            background-color: var(--rose-principal);
            color: white;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 0.7rem;
            margin-left: 5px;
        }
        
        .texte-inactif {
            color: var(--gris-clair);
            font-style: italic;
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
        
        .liens-admin {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 40px;
        }
        
        .lien-admin {
            display: inline-block;
            padding: 12px 25px;
            background: linear-gradient(135deg, var(--bleu-ciel), var(--bleu-fonce));
            color: var(--texte-clair);
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: all 0.3s;
        }
        
        .lien-admin:hover {
            background: linear-gradient(135deg, var(--bleu-fonce), var(--bleu-ciel));
            transform: translateY(-2px);
        }
        
        @media (max-width: 1200px) {
            .tableau-commandes, .tableau-administrateurs {
                display: block;
                overflow-x: auto;
            }
        }
        
        @media (max-width: 768px) {
            .page-admin {
                padding: 20px 10px;
            }
            
            .section-admin {
                padding: 20px;
            }
            
            .liens-admin {
                flex-direction: column;
                align-items: center;
            }
            
            .lien-admin {
                width: 100%;
                text-align: center;
                margin-bottom: 10px;
            }
        }
    </style>
</head>
<body>

    <div class="page-admin">
        <h1 class="titre-admin">Panneau d'Administration</h1>
        
        <?php if (!empty($message)): ?>
            <div class="message message-succes"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if (!empty($erreur)): ?>
            <div class="message message-erreur"><?php echo $erreur; ?></div>
        <?php endif; ?>
        
        <div class="section-admin">
            <h2 class="sous-titre-admin">Commandes clients</h2>
            
            <?php if (count($commandes) > 0): ?>
                <table class="tableau-commandes">
                    <thead>
                        <tr>
                            <th class="colonne-nom">Nom client</th>
                            <th class="colonne-telephone">Téléphone</th>
                            <th class="colonne-adresse">Adresse</th>
                            <th class="colonne-produits">Produits commandés</th>
                            <th class="colonne-total">Total</th>
                            <th class="colonne-date">Date commande</th>
                            <th class="colonne-statut">Statut</th>
                            <th class="colonne-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($commandes as $commande): ?>
                            <tr>
                                <td class="colonne-nom"><?php echo htmlspecialchars($commande['nom_client'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td class="colonne-telephone"><?php echo htmlspecialchars($commande['telephone'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td class="colonne-adresse"><?php echo htmlspecialchars($commande['adresse'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td class="colonne-produits">
                                    <div style="max-height: 100px; overflow-y: auto;">
                                        <?php 
                                        echo nl2br(htmlspecialchars($commande['produits_commande'], ENT_QUOTES, 'UTF-8')); 
                                        ?>
                                    </div>
                                </td>
                                <td class="colonne-total"><?php echo number_format($commande['total'], 0, ',', ' '); ?> FC</td>
                                <td class="colonne-date">
                                    <?php 
                                    echo date('d/m/Y H:i', strtotime($commande['date_commande'])); 
                                    ?>
                                </td>
                                <td class="colonne-statut">
                                    <select class="statut-select" onchange="changerStatut(<?php echo $commande['id']; ?>, this.value)">
                                        <option value="en_attente" <?php echo $commande['statut'] == 'en_attente' ? 'selected' : ''; ?>>
                                            En attente
                                        </option>
                                        <option value="livre" <?php echo $commande['statut'] == 'livre' ? 'selected' : ''; ?>>
                                            Livré
                                        </option>
                                    </select>
                                </td>
                                <td class="colonne-actions">
                                    <button class="bouton-action bouton-supprimer" 
                                            onclick="supprimerCommande(<?php echo $commande['id']; ?>)">
                                        Supprimer
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>Aucune commande pour le moment.</p>
            <?php endif; ?>
        </div>
        
        <!-- SECTION : GESTION DES ADMINISTRATEURS -->
        <div class="section-admin">
            <h2 class="sous-titre-admin">Gestion des administrateurs</h2>
            
            <?php if (count($administrateurs) > 0): ?>
                <table class="tableau-administrateurs">
                    <thead>
                        <tr>
                            <th class="colonne-id">ID</th>
                            <th class="colonne-nom-admin">Nom d'utilisateur</th>
                            <th class="colonne-email">Email</th>
                            <th class="colonne-date-admin">Date de création</th>
                            <th class="colonne-actions-admin">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($administrateurs as $admin): ?>
                            <tr>
                                <td class="colonne-id"><?php echo $admin['id']; ?></td>
                                <td class="colonne-nom-admin">
                                    <?php echo htmlspecialchars($admin['nom_utilisateur'], ENT_QUOTES, 'UTF-8'); ?>
                                    <?php if ($admin['id'] == $_SESSION['admin_id']): ?>
                                        <span class="badge-actuel">(Actuel)</span>
                                    <?php endif; ?>
                                </td>
                                <td class="colonne-email"><?php echo htmlspecialchars($admin['email'] ?? 'Non renseigné', ENT_QUOTES, 'UTF-8'); ?></td>
                                <td class="colonne-date-admin">
                                    <?php echo date('d/m/Y H:i', strtotime($admin['date_creation'])); ?>
                                </td>
                                <td class="colonne-actions-admin">
                                    <?php if ($admin['id'] != $_SESSION['admin_id']): ?>
                                        <button class="bouton-action bouton-supprimer" 
                                                onclick="supprimerAdmin(<?php echo $admin['id']; ?>)">
                                            Supprimer
                                        </button>
                                    <?php else: ?>
                                        <span class="texte-inactif">Non modifiable</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>Aucun administrateur enregistré.</p>
            <?php endif; ?>
        </div>
        
        <div class="liens-admin">
            <a href="gestionProduits.php" class="lien-admin">Gérer les produits</a>
            <a href="ajoutAdmin.php" class="lien-admin">Ajouter un administrateur</a>
            <a href="logout.php" class="lien-admin">Déconnexion</a>
        </div>
    </div>
    
    <script>
    function supprimerCommande(id) {
        if (confirm('Êtes-vous sûr de vouloir supprimer cette commande ?')) {
            window.location.href = 'admin.php?action=supprimer_commande&id=' + id;
        }
    }
    
    function changerStatut(id, nouveauStatut) {
        window.location.href = 'admin.php?action=changer_statut&id=' + id + '&statut=' + nouveauStatut;
    }
    
    function supprimerAdmin(id) {
        if (confirm('Êtes-vous sûr de vouloir supprimer cet administrateur ? Cette action est irréversible.')) {
            window.location.href = 'admin.php?action=supprimer_admin&id=' + id;
        }
    }
    </script>
    
    <?php include 'footer.php'; ?>
</body>
</html>