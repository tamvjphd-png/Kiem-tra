<?php
class Category
{
    public static function all(): array
    {
        $stmt = Database::getConnection()->query("SELECT id, name FROM categories ORDER BY name");
        return $stmt->fetchAll();
    }

    public static function exists(int $id): bool
    {
        $stmt = Database::getConnection()->prepare("SELECT COUNT(*) FROM categories WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetchColumn() > 0;
    }
}
