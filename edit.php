<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <title>Modification de contact</title>
</head>
<body>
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

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nom = $_POST['nom'] ?? '';
        $email = $_POST['email'] ?? '';
        $telephone = $_POST['telephone'] ?? '';
        $societe = $_POST['societe'] ?? '';

        $stmt = $conn->prepare("UPDATE contacts SET nom = :nom, email = :email, telephone = :telephone, societe = :societe WHERE id = :id");
        $stmt->bindValue(':nom', $nom);
        $stmt->bindValue(':email', $email);
        $stmt->bindValue(':telephone', $telephone);
        $stmt->bindValue(':societe', $societe);
        $stmt->bindValue(':id', $contact['id'], PDO::PARAM_INT);

        if ($stmt->execute()) {
            header('Location: index.php');
            exit;
        } else {
            echo 'Erreur lors de la mise à jour du contact.';
        }
    }

    ?>
    <div class="min-h-screen flex flex-col">
        <header class="bg-blue-600 text-white p-4">
            <h1 class="text-2xl font-bold">Modifier un contact - Mini-CRM</h1>
        </header>
        <main class="flex-grow p-6 bg-gray-100">
            <h2 class="text-xl font-semibold mb-4">Modifier le contact</h2>
            <form action="edit.php?id=<?php echo htmlspecialchars($contact['id']); ?>" method="post" class="bg-white p-6 rounded-lg shadow-md max-w-lg">
                <div class="mb-4">
                    <label for="nom" class="block text-gray-700 font-medium mb-2">*Nom :</label>
                    <input type="text" id="nom" name="nom" value="<?php echo htmlspecialchars($contact['nom']); ?>" required class="w-full border border-gray-300 p-2 rounded-lg">
                </div>
                <div class="mb-4">
                    <label for="email" class="block text-gray-700 font-medium mb-2">*Email :</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($contact['email']); ?>" required class="w-full border border-gray-300 p-2 rounded-lg">
                </div>
                <div class="mb-4">
                    <label for="telephone" class="block text-gray-700 font-medium mb-2">Téléphone :</label>
                    <input type="text" id="telephone" name="telephone" value="<?php echo htmlspecialchars($contact['telephone'] ?? ''); ?>" class="w-full border border-gray-300 p-2 rounded-lg">
                </div>
                <div class="mb-4">
                    <label for="societe" class="block text-gray-700 font-medium mb-2">Société :</label>
                    <input type="text" id="societe" name="societe" value="<?php echo htmlspecialchars($contact['societe'] ?? ''); ?>" class="w-full border border-gray-300 p-2 rounded-lg">
                </div>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Mettre à jour le contact</button>
                <p class="text-gray-600 mt-2">* Champs obligatoires</p>
            </form>   
        </main>
    </div>
</body>
</html>