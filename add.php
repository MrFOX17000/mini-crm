<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <title>Ajout de contacts</title>
</head>
<body>
    <div class="min-h-screen flex flex-col">
        <header class="bg-blue-600 text-white p-4">
            <h1 class="text-2xl font-bold">Ajouter un contact - Mini-CRM</h1>
        </header>
        <main class="flex-grow p-6 bg-gray-100">
            <h2 class="text-xl font-semibold mb-4">Ajouter un nouveau contact</h2>
            <form action="add.php" method="post" class="bg-white p-6 rounded-lg shadow-md max-w-lg">
                <div class="mb-4">
                    <label for="nom" class="block text-gray-700 font-medium mb-2">*Nom :</label>
                    <input type="text" id="nom" name="nom" required class="w-full border border-gray-300 p-2 rounded-lg">
                </div>
                <div class="mb-4">
                    <label for="email" class="block text-gray-700 font-medium mb-2">*Email :</label>
                    <input type="email" id="email" name="email" required class="w-full border border-gray-300 p-2 rounded-lg">
                </div>
                <div class="mb-4">
                    <label for="telephone" class="block text-gray-700 font-medium mb-2">Téléphone :</label>
                    <input type="text" id="telephone" name="telephone" class="w-full border border-gray-300 p-2 rounded-lg">
                </div>
                <div class="mb-4">
                    <label for="societe" class="block text-gray-700 font-medium mb-2">Société :</label>
                    <input type="text" id="societe" name="societe" class="w-full border border-gray-300 p-2 rounded-lg">
                </div>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Ajouter le contact</button>
                <p class="text-gray-600 mt-2">* Champs obligatoires</p>
            </form>
        </main>
    </div>
</body>
</html>

<?php
require_once 'inc/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $telephone = $_POST['telephone'] ?? null;
    $societe = $_POST['societe'] ?? null;

    $stmt = $conn->prepare("INSERT INTO contacts (nom, email, telephone, societe, date_creation) VALUES (:nom, :email, :telephone, :societe, NOW())");
    $stmt->bindParam(':nom', $nom);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':telephone', $telephone);
    $stmt->bindParam(':societe', $societe);

    if ($stmt->execute()) {
        header('Location: index.php');
        exit;
    } else {
        echo "<p class='text-red-600 mt-4'>Erreur lors de l'ajout du contact. Veuillez réessayer.</p>";
    }
}