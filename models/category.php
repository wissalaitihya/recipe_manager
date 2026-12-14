<?php

require_once __DIR__ . '/../config/db.php';

class CategoryModel
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function getCategories(): array
    {
        $stmt = $this->pdo->query("SELECT id, name FROM categories");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

class_alias(CategoryModel::class, 'Category_model');
