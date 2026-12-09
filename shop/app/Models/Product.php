<?php
class Product
{
    /**
     * Lấy danh sách sản phẩm kèm tên danh mục (JOIN).
     * Nếu có $categoryId thì lọc theo danh mục.
     */
    public static function allWithCategory(?int $categoryId = null): array
    {
        $sql = "SELECT p.id, p.name, p.price, p.quantity, p.category_id,
                       c.name AS category_name
                FROM products p
                INNER JOIN categories c ON p.category_id = c.id";

        $params = [];
        if ($categoryId !== null) {
            $sql .= " WHERE p.category_id = :category_id";
            $params[':category_id'] = $categoryId;
        }

        $sql .= " ORDER BY p.id DESC";

        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function create(array $data): bool
    {
        $sql = "INSERT INTO products (name, price, quantity, category_id)
                VALUES (:name, :price, :quantity, :category_id)";

        $stmt = Database::getConnection()->prepare($sql);
        return $stmt->execute([
            ':name'        => $data['name'],
            ':price'       => $data['price'],
            ':quantity'    => $data['quantity'],
            ':category_id' => $data['category_id'],
        ]);
    }

    public static function delete(int $id): bool
    {
        $stmt = Database::getConnection()->prepare("DELETE FROM products WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }
}
