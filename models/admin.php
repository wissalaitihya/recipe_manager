<?php

require_once __DIR__ . '/../config/db.php';

class Admin
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function countUsers()
    {
        $sql = "SELECT COUNT(*) FROM users";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchColumn();
    }

    public function countRecipes()
    {
        $sql = "SELECT COUNT(*) FROM recette";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchColumn();
    }

    public function countPublicRecipes()
    {
        $sql = "SELECT COUNT(*) FROM recette WHERE visibility = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['public']);

        return $stmt->fetchColumn();
    }

    public function countPrivateRecipes()
    {
        $sql = "SELECT COUNT(*) FROM recette WHERE visibility = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['private']);

        return $stmt->fetchColumn();
    }

    public function countCategories()
    {
        $sql = "SELECT COUNT(*) FROM categories";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchColumn();
    }
    public function getAllUsers()
{
    $sql = "SELECT id, username, email, role
            FROM users
            ORDER BY id ASC";

    $stmt = $this->pdo->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
    public function getAllRecipes()
{
    $sql = "SELECT r.id, r.title, r.visibility,
                   u.username AS author,
                   c.name AS category
            FROM recette r
            JOIN users u ON r.users_id = u.id
            JOIN categories c ON r.categories_id = c.id
            ORDER BY r.id DESC";

    $stmt = $this->pdo->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}