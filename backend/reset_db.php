<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306', 'root', '');
    $pdo->exec('DROP DATABASE IF EXISTS reclamations_new');
    $pdo->exec('CREATE DATABASE reclamations_new');
    echo "Base de données 'reclamations_new' recréée avec succès.\n";
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage() . "\n";
}
