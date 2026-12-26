<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';

require_once __DIR__ . '/../models/favorites.php';

class favoriteController
{
    private $favoriteModel;

    public function __construct()
    {
        $this->favoriteModel = new Favorite_model();
    }

    public function toggleFavoriteDash()
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: ../views/auth/login.php");
            exit();
        }

        $user_id = $_SESSION['user_id'];
       $recette_id = $_POST['id'] ?? null;

        if ($recette_id) {
            if ($this->favoriteModel->isFavorite($user_id, $recette_id)) {
                $this->favoriteModel->removeFavorite($user_id, $recette_id);
            } else {
                $this->favoriteModel->addFavorite($user_id, $recette_id);
            }
        }

        header("Location: ../views/recipes/dashboard.php");
        exit();
    }

    public function toggleFavoriteFav()
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: ../views/auth/login.php");
            exit();
        }

        $user_id = $_SESSION['user_id'];
        $recette_id = $_POST['id'] ?? null;

        if ($recette_id) {
            if ($this->favoriteModel->isFavorite($user_id, $recette_id)) {
                $this->favoriteModel->removeFavorite($user_id, $recette_id);
            }
        }

        header("Location: ../views/recipes/favorites.php");
        exit();
    }
}

$action = $_GET['action'] ?? null;
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit();
}

Csrf::verify();
$controller = new favoriteController();

if ($action === 'toggleFavoriteDash') {
    $controller->toggleFavoriteDash();
} elseif ($action === 'toggleFavoriteFav') {
    $controller->toggleFavoriteFav();
} else {
    header("Location: ../views/recipes/dashboard.php");
    exit();
}