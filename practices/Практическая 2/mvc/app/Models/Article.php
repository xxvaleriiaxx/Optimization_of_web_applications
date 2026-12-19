<?php
namespace App\Models;

use App\Core\Database;

class Article
{
    public function all(): array
    {
        return Database::pdo()
            ->query("SELECT * FROM articles ORDER BY created_at DESC")
            ->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = Database::pdo()->prepare("SELECT * FROM articles WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }
}
