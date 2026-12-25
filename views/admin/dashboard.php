<?php

require_once __DIR__ . '/../../includes/auth.php';

exigerAdmin();

if (!isset($totalUsers)) {
    header('Location: ../../controllers/AdminController.php');
    exit();
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - Matbakhi</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f5efe6;
            color: #292929;
        }

        header {
            background-color: white;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h2 {
            color: #b63828;
            margin: 0;
        }

        header a {
            color: #b63828;
            text-decoration: none;
        }

        main {
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .card {
            background-color: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .card h3 {
            font-size: 16px;
            color: #666;
        }

        .card p {
            font-size: 32px;
            font-weight: bold;
            color: #b63828;
            margin: 10px 0;
        }
    </style>
</head>

<body>

<header>
    <h2>Matbakhi | Administration</h2>

    <a href="../views/recipes/dashboard.php">
        Retour au site
    </a>
</header>

<main>

    <h1>Tableau de bord</h1>

    <p>
        Bienvenue,
        <?= htmlspecialchars($_SESSION['user_name'], ENT_QUOTES, 'UTF-8') ?>
    </p>

    <div class="stats">

        <div class="card">
            <h3>Utilisateurs</h3>
            <p><?= (int) $totalUsers ?></p>
        </div>

        <div class="card">
            <h3>Total des recettes</h3>
            <p><?= (int) $totalRecipes ?></p>
        </div>

        <div class="card">
            <h3>Recettes publiques</h3>
            <p><?= (int) $publicRecipes ?></p>
        </div>

        <div class="card">
            <h3>Recettes privées</h3>
            <p><?= (int) $privateRecipes ?></p>
        </div>

        <div class="card">
            <h3>Catégories</h3>
            <p><?= (int) $totalCategories ?></p>
        </div>

    </div>

</main>

</body>
</html>