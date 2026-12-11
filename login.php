<?php
/**
 * PAGE DE CONNEXION ADMINISTRATEUR
 * 
 * Cette page gère l'authentification des administrateurs
 * Elle vérifie les identifiants et crée la session si la connexion est réussie
 */

// Démarrage de la session pour pouvoir utiliser les variables $_SESSION
session_start();

// Inclusion de la configuration de la base de données
include 'BdConfig.php';

// Initialisation de la variable d'erreur
$erreur = '';

/**
 * VÉRIFICATION SI L'ADMINISTRATEUR EST DÉJÀ CONNECTÉ
 */
if (isset($_SESSION['admin_connecte']) && $_SESSION['admin_connecte'] === true) {
    header('Location: admin.php');
    exit;
}

/**
 * TRAITEMENT DU FORMULAIRE DE CONNEXION
 */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom_utilisateur = htmlspecialchars($_POST['nom_utilisateur']);
    $mot_de_passe = $_POST['mot_de_passe'];
    
    try {
        $stmt = $conn->prepare("SELECT * FROM administrateurs WHERE nom_utilisateur = ?");
        $stmt->execute([$nom_utilisateur]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($admin && password_verify($mot_de_passe, $admin['mot_de_passe'])) {
            $_SESSION['admin_connecte'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_nom'] = $admin['nom_utilisateur'];
            
            header('Location: admin.php');
            exit;
        } else {
            $erreur = "Nom d'utilisateur ou mot de passe incorrect.";
        }
    } catch (PDOException $e) {
        $erreur = "Erreur lors de la connexion : " . $e->getMessage();
    }
}

// Vérification et création d'un administrateur par défaut si nécessaire
try {
    $stmt = $conn->query("SELECT COUNT(*) as count FROM administrateurs");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($result['count'] == 0) {
        $mot_de_passe_hash = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO administrateurs (nom_utilisateur, mot_de_passe, email) VALUES (?, ?, ?)");
        $stmt->execute(['admin', $mot_de_passe_hash, 'admin@nkoleshop.com']);
    }
} catch (PDOException $e) {
    error_log("Erreur lors de la vérification/création admin: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Admin - N'kôlé Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .page-connexion {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: linear-gradient(135deg, var(--noir-clair), var(--gris-fonce));
        }
        
        .carte-connexion {
            background: linear-gradient(135deg, var(--noir), var(--noir-clair));
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            width: 100%;
            max-width: 400px;
        }
        
        .titre-connexion {
            color: var(--rose-principal);
            text-align: center;
            margin-bottom: 30px;
            font-size: 1.8rem;
        }
        
        .titre-connexion i {
            margin-right: 10px;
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
        
        .bouton-connexion {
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
        
        .bouton-connexion:hover {
            background: linear-gradient(135deg, var(--rose-fonce), var(--rose-principal));
        }
        
        .message-erreur {
            background-color: rgba(244, 67, 54, 0.2);
            color: #f44336;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            border: 1px solid #f44336;
        }
        
        .liens-connexion {
            text-align: center;
            margin-top: 20px;
        }
        
        .liens-connexion a {
            color: var(--texte-gris);
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .liens-connexion a:hover {
            color: var(--rose-principal);
        }
    </style>
</head>
<body>
    <div class="page-connexion">
        <div class="carte-connexion">
            <h1 class="titre-connexion"><i class="fas fa-lock"></i> Connexion Admin</h1>
            
            <?php if (!empty($erreur)): ?>
                <div class="message-erreur"><?php echo $erreur; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="login.php">
                <div class="groupe-formulaire">
                    <label for="nom_utilisateur">Nom d'utilisateur</label>
                    <input type="text" id="nom_utilisateur" name="nom_utilisateur" required>
                </div>
                
                <div class="groupe-formulaire">
                    <label for="mot_de_passe">Mot de passe</label>
                    <input type="password" id="mot_de_passe" name="mot_de_passe" required>
                </div>
                
                <button type="submit" class="bouton-connexion">Se connecter</button>
            </form>
            
            <div class="liens-connexion">
                <a href="index.php">← Retour à l'accueil</a>
            </div>
        </div>
    </div>
</body>
</html>