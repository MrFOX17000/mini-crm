<?php

// Exemple de configuration pour le fichier db.php
// Copiez ce fichier en "db.php" et modifiez les infos si nécessaire.

$host = 'localhost';
$dbname = 'mini_crm';
$username = 'exemple_user';
$password = 'exemple_password';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}