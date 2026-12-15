<?php

require_once __DIR__ . '/../config/db.php';

class RecipeModel
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function create_recette($users_id, $title, $categories_id, $temp_de_production, $ingredient, $instructions, $portions, $image = null, $visibility = 'private'): bool
    {
        $sql = "INSERT INTO recette
                (users_id, categories_id, title, temp_de_production, ingredient, instructions, portions, image, visibility)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            $users_id,
            $categories_id,
            $title,
            $temp_de_production,
            $ingredient,
            $instructions,
            $portions,
            $image,
            $visibility
        ]);
    }

    public function getAllRecipes($category_id = null): array
    {
        $sql = "SELECT r.*, c.name as category_name, u.username as chef_name
                FROM recette r
                LEFT JOIN categories c ON r.categories_id = c.id
                LEFT JOIN users u ON r.users_id = u.id
                WHERE r.visibility = 'public'";

        $params = [];

        if ($category_id) {
            $sql .= " AND r.categories_id = ?";
            $params[] = $category_id;
        }

        $sql .= " ORDER BY r.create_time DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRecipesByUser($user_id, $category_id = null, $search = null): array
    {
        $sql = "SELECT r.*, c.name as category_name
                FROM recette r
                LEFT JOIN categories c ON r.categories_id = c.id
                WHERE r.users_id = ?";

        $params = [$user_id];

        if ($category_id) {
            $sql .= " AND r.categories_id = ?";
            $params[] = $category_id;
        }

        if ($search) {
            $sql .= " AND (r.title LIKE ? OR r.ingredient LIKE ?)";
            $params[] = '%' . $search . '%';
            $params[] = '%' . $search . '%';
        }

        $sql .= " ORDER BY r.create_time DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function update_recette($id, $users_id, $title, $categories_id, $temp_de_production, $ingredient, $instructions, $portions, $image = null, $visibility = null): bool
    {
        if ($image) {

            $sql = "UPDATE recette SET
                    title = ?,
                    categories_id = ?,
                    temp_de_production = ?,
                    ingredient = ?,
                    instructions = ?,
                    portions = ?,
                    image = ?,
                    visibility = COALESCE(?, visibility)
                    WHERE id = ? AND users_id = ?";

            $stmt = $this->pdo->prepare($sql);

            return $stmt->execute([
                $title,
                $categories_id,
                $temp_de_production,
                $ingredient,
                $instructions,
                $portions,
                $image,
                $visibility,
                $id,
                $users_id
            ]);

        } else {

            $sql = "UPDATE recette SET
                    title = ?,
                    categories_id = ?,
                    temp_de_production = ?,
                    ingredient = ?,
                    instructions = ?,
                    portions = ?,
                    visibility = COALESCE(?, visibility)
                    WHERE id = ? AND users_id = ?";

            $stmt = $this->pdo->prepare($sql);

            return $stmt->execute([
                $title,
                $categories_id,
                $temp_de_production,
                $ingredient,
                $instructions,
                $portions,
                $visibility,
                $id,
                $users_id
            ]);
        }
    }

    public function delete_recette($users_id, $id): bool
    {
        $sql = "DELETE FROM recette WHERE users_id = ? AND id = ?";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([$users_id, $id]);
    }
}

class_alias(RecipeModel::class, 'Recette_model');