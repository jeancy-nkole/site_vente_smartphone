<?php
/**
 * FICHIER DE CONFIGURATION DE LA BASE DE DONNÉES
 * 
 * Ce fichier établit la connexion à la base de données MySQL
 * et crée les tables nécessaires si elles n'existent pas.
 * Il utilise PDO (PHP Data Objects) pour une connexion sécurisée.
 */

// Configuration des paramètres de connexion à la base de données
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "nkole_shopBD";

try {
    /**
     * CRÉATION DE LA CONNEXION PDO
     */
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    /**
     * CRÉATION DE LA TABLE ADMINISTRATEURS
     */
    $sql_admin = "CREATE TABLE IF NOT EXISTS administrateurs (
        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        nom_utilisateur VARCHAR(50) NOT NULL UNIQUE,
        mot_de_passe VARCHAR(255) NOT NULL,
        email VARCHAR(100),
        date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->exec($sql_admin);
    
    /**
     * CRÉATION DE LA TABLE PRODUITS
     */
    $sql_produits = "CREATE TABLE IF NOT EXISTS produits (
        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        marque VARCHAR(50) NOT NULL,
        model VARCHAR(50) NOT NULL,
        version VARCHAR(100),
        description TEXT,
        prix DECIMAL(10,2) NOT NULL,
        image VARCHAR(255),
        stock INT(5) DEFAULT 0,
        date_ajout TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->exec($sql_produits);
    
    /**
     * CRÉATION DE LA TABLE COMMANDES
     */
    $sql_commandes = "CREATE TABLE IF NOT EXISTS commandes (
        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        nom_client VARCHAR(100) NOT NULL,
        telephone VARCHAR(20) NOT NULL,
        adresse TEXT NOT NULL,
        produits_commande TEXT NOT NULL,
        total DECIMAL(10,2) NOT NULL,
        statut ENUM('en_attente', 'livre') DEFAULT 'en_attente',
        date_commande TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->exec($sql_commandes);
    
} catch(PDOException $e) {
    echo "Erreur de connexion : " . $e->getMessage();
}
?>