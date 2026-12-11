<?php 
/**
 * PAGE D'AJOUT D'ADMINISTRATEUR - INTERFACE ADMIN
 * 
 * Cette page permet aux administrateurs existants d'ajouter
 * de nouveaux administrateurs au système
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

/**
 * TRAITEMENT DU FORMULAIRE D'AJOUT D'ADMINISTRATEUR
 */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom_utilisateur = htmlspecialchars($_POST['nom_utilisateur']);
    $mot_de_passe = $_POST['mot_de_passe'];
    $confirmation_mot_de_passe = $_POST['confirmation_mot_de_passe'];
    $email = htmlspecialchars($_POST['email']);
    
    if (empty($nom_utilisateur) || empty($mot_de_passe) || empty($confirmation_mot_de_passe)) {
        $erreur = "Tous les champs obligatoires doivent être remplis.";
    } 
    elseif ($mot_de_passe !== $confirmation_mot_de_passe) {
        $erreur = "Les mots de passe ne correspondent pas.";
    } 
    elseif (strlen($mot_de_passe) < 5) {
        $erreur = "Le mot de passe doit contenir au moins 6 caractères.";
    } else {
        try {
            $stmt = $conn->prepare("SELECT id FROM administrateurs WHERE nom_utilisateur = ?");
            $stmt->execute([$nom_utilisateur]);
            
            if ($stmt->fetch()) {
                $erreur = "Ce nom d'utilisateur est déjà utilisé.";
            } else {
                $mot_de_passe_hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
                
                $stmt = $conn->prepare("INSERT INTO administrateurs (nom_utilisateur, mot_de_passe, email) VALUES (?, ?, ?)");
                $stmt->execute([$nom_utilisateur, $mot_de_passe_hash, $email]);
                
                $message = "Nouvel administrateur ajouté avec succès.";
            }
        } catch (PDOException $e) {
            $erreur = "Erreur lors de l'ajout de l'administrateur : " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter Admin - N'kôlé Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .page-ajout-admin {
            padding: 40px 20px;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .titre-page {
            text-align: center;
            color: var(--rose-principal);
            margin-bottom: 30px;
            font-size: 2.5rem;
        }
        
        .carte-formulaire {
            background: linear-gradient(135deg, var(--noir-clair), var(--gris-fonce));
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }
        
        .groupe-formulaire {
            margin-bottom: 20px;
        }
        
        .groupe-formulaire label {
            display: block;
            margin-bottom: 8px;
            color: var(--texte-clair);
            font-weight: 500;
        }
        
        .groupe-formulaire input {
            width: 100%;
            padding: 12px 15px;
            background-color: var(--noir);
            border: 1px solid var(--gris);
            border-radius: 8px;
            color: var(--texte-clair);
            font-size: 1rem;
            transition: border-color 0.3s;
        }
        
        .groupe-formulaire input:focus {
            border-color: var(--rose-principal);
            outline: none;
        }
        
        .bouton-submit {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, var(--rose-principal), var(--rose-fonce));
            color: var(--texte-clair);
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }
        
        .bouton-submit:hover {
            background: linear-gradient(135deg, var(--rose-fonce), var(--rose-principal));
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
        
        @media (max-width: 768px) {
            .page-ajout-admin {
                padding: 20px 10px;
            }
            
            .carte-formulaire {
                padding: 20px;
            }
            
            .liens-nav {
                flex-direction: column;
                align-items: center;
            }
            
            .lien-nav {
                width: 100%;
                text-align: center;
                margin-bottom: 10px;
            }
        }
    </style>
</head>
<body>
    
    <div class="page-ajout-admin">
        <h1 class="titre-page">Ajouter un administrateur</h1>
        
        <?php if (!empty($message)): ?>
            <div class="message message-succes"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if (!empty($erreur)): ?>
            <div class="message message-erreur"><?php echo $erreur; ?></div>
        <?php endif; ?>
        
        <div class="carte-formulaire">
            <form method="POST" action="ajoutAdmin.php">
                <div class="groupe-formulaire">
                    <label for="nom_utilisateur">Nom d'utilisateur</label>
                    <input type="text" id="nom_utilisateur" name="nom_utilisateur" required>
                </div>
                
                <div class="groupe-formulaire">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email">
                </div>
                
                <div class="groupe-formulaire">
                    <label for="mot_de_passe">Mot de passe</label>
                    <input type="password" id="mot_de_passe" name="mot_de_passe" required>
                </div>
                
                <div class="groupe-formulaire">
                    <label for="confirmation_mot_de_passe">Confirmation du mot de passe</label>
                    <input type="password" id="confirmation_mot_de_passe" name="confirmation_mot_de_passe" required>
                </div>
                
                <button type="submit" class="bouton-submit">Ajouter l'administrateur</button>
            </form>
        </div>
        
        <div class="liens-nav">
            <a href="admin.php" class="lien-nav">Retour à l'administration</a>
            <a href="gestionProduits.php" class="lien-nav">Gérer les produits</a>
        </div>
    </div>
    
    <?php include 'footer.php'; ?>
</body>
</html>