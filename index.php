<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <title>Projet mini-CRM</title>
</head>
<body>
    <div class="min-h-screen flex flex-col">
        <header class="bg-blue-600 text-white p-4">
            <h1 class="text-2xl font-bold">Mini-CRM</h1>
        </header>
        <main class="flex-grow p-6 bg-gray-100">
            <h2 class="text-xl font-semibold mb-4">Bienvenue dans l'application Mini-CRM</h2>
            <p class="mb-4">Ceci est une application CRM simple construite avec PHP et Tailwind CSS.</p>
            <div class="mb-6 flex justify-between items-center">
                <div class="size-w-2/3 items-center">                
                    <a href="add.php" class="margin-0 border border-gray-300 p-2 rounded-lg bg-white hover:bg-blue-600 hover:text-white">Ajouter un contact</a>
                </div>
                <form method="get" class="size-w-1/3 flex items-center gap-2" action="index.php">
                    <label for="sort_by" class="mr-2 font-medium h-10 flex items-center">Trier par :</label>
                    <select name="sort_by" id="sort_by" class="border border-gray-300 p-2 rounded-lg bg-white text-gray-800">
                        <option value="date_creation" <?php echo (($current_sort ?? ($_GET['sort_by'] ?? 'date_creation')) === 'date_creation') ? 'selected' : ''; ?>>Date de création</option>
                        <option value="nom" <?php echo (($current_sort ?? ($_GET['sort_by'] ?? 'date_creation')) === 'nom') ? 'selected' : ''; ?>>Nom</option>
                        <option value="societe" <?php echo (($current_sort ?? ($_GET['sort_by'] ?? 'date_creation')) === 'societe') ? 'selected' : ''; ?>>Société</option>
                    </select>
                    <button type="submit" class="ml-2 border border-gray-300 px-4 h-10 flex items-center rounded-lg bg-white hover:bg-blue-600 hover:text-white">Trier</button>
                </form>
            </div>
            <?php
            require_once 'inc/db.php';

            // Pagination + tri via GET pour rester cohérent avec les liens Suivant/Précédent
            $results_per_page = 10;
            $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
            if ($page < 1) { $page = 1; }
            $offset = ($page - 1) * $results_per_page;

            $allowed_sorts = ['nom', 'societe', 'date_creation'];
            $current_sort = $_GET['sort_by'] ?? 'date_creation';
            if (!in_array($current_sort, $allowed_sorts, true)) {
                $current_sort = 'date_creation';
            }

            $order_sql = ($current_sort === 'date_creation') ? 'date_creation DESC' : $current_sort . ' ASC';

            // Total pour pagination
            $total_results = (int) $conn->query("SELECT COUNT(*) FROM contacts")->fetchColumn();
            $total_pages = max(1, (int) ceil($total_results / $results_per_page));
            if ($page > $total_pages) {
                $page = $total_pages;
                $offset = ($page - 1) * $results_per_page;
            }

            // Récupération page courante
            $stmt = $conn->prepare("SELECT * FROM contacts ORDER BY $order_sql LIMIT :limit OFFSET :offset");
            $stmt->bindValue(':limit', $results_per_page, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            ?>
            <table class="min-w-full border-collapse border border-gray-200 bg-white">
                <thead>
                    <tr>
                        <th class="border border-gray-300 p-2">Nom</th>
                        <th class="border border-gray-300 p-2">Email</th>
                        <th class="border border-gray-300 p-2">Téléphone</th>
                        <th class="border border-gray-300 p-2">Société</th>
                        <th class="border border-gray-300 p-2">Date de création</th>
                        <th class="border border-gray-300 p-2">Modifier</th>
                        <th class="border border-gray-300 p-2">Supprimer</th>
                    </tr>
                </thead>
                <tbody>
            <?php
                foreach  ($stmt as $row) {
                    print "<tr>";
                    print "<td class=\"border border-gray-300 p-2\">" . $row['nom'] . "</td>";
                    print "<td class=\"border text-blue-600 hover:text-blue-800 underline border-gray-300 p-2\">" . "<a href=\"mailto:" . $row['email'] . "\">" . $row['email'] . "</a></td>";
                    if(!empty($row['telephone'])) {
                        print  "<td class=\"border border-gray-300 p-2\">" . $row['telephone'] . "</td>";;
                    }else{
                        print "<td class=\"border border-gray-300 p-2\">N/A</td>";
                    }
                    if(!empty($row['societe'])) {
                        print  "<td class=\"border border-gray-300 p-2\">" . $row['societe'] . "</td>";
                    }else{
                        print "<td class=\"border border-gray-300 p-2\">N/A</td>";
                    }
                    print "<td class=\"border border-gray-300 p-2\">" . date('d/m/Y H:i:s', strtotime($row['date_creation'])) . "</td>";
                    print "<td class=\"border text-blue-600 hover:text-blue-800 underline border-gray-300 p-2\"><a href=\"edit.php?id=" . $row['id'] . "\">Modifier</a></td>";
                    print "<td class=\"border text-blue-600 hover:text-blue-800 underline border-gray-300 p-2\"><a href=\"delete.php?id=" . $row['id'] . "\">Supprimer</a></td>";
                    print "</tr>";
                }
            ?>
                </tbody>
            </table>
        <p class="text-center"><?php echo $page; ?> / <?php echo $total_pages; ?></p>
        <nav class="mt-4 flex justify-center">
            <?php if ($page > 1): ?>
                <a href="index.php?page=<?php echo $page - 1; ?>&sort_by=<?php echo urlencode($current_sort); ?>" class="mr-2 border border-gray-300 px-4 py-2 rounded-lg bg-white hover:bg-blue-600 hover:text-white">Précédent</a>
            <?php endif; ?>
            <?php if ($page < $total_pages): ?>
                <a href="index.php?page=<?php echo $page + 1; ?>&sort_by=<?php echo urlencode($current_sort); ?>" class="border border-gray-300 px-4 py-2 rounded-lg bg-white hover:bg-blue-600 hover:text-white">Suivant</a>
            <?php endif; ?>
        </main>
        <footer class="bg-gray-800 text-white p-4 text-center">
            &copy; 2025 Mini-CRM. Tous droits réservés.
        </footer>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        var el = document.getElementById('sort_by');
        if (el) {
            new Choices(el, {
                searchEnabled: false,
                shouldSort: false,
                itemSelectText: '',
                position: 'bottom',
                allowHTML: false
            });
        }
    });
    </script>
</body>
</html>