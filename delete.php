<?php
require_once 'inc/db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo 'ID de contact invalide.';
    exit;
}

$contact = $conn->prepare("SELECT * FROM contacts WHERE id = :id");
$contact->bindValue(':id', $_GET['id'], PDO::PARAM_INT);
$contact->execute();
$contact = $contact->fetch(PDO::FETCH_ASSOC);

if (!$contact) {
    echo 'Contact introuvable.';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $conn->prepare("DELETE FROM contacts WHERE id = :id");
    $stmt->bindValue(':id', $contact['id'], PDO::PARAM_INT);

    if ($stmt->execute()) {
        header('Location: index.php');
        exit;
    } else {
        echo 'Erreur lors de la suppression du contact.';
    }
}

?>