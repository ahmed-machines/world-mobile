<?php

declare(strict_types=1);

namespace App\Models;

class Review extends BaseModel
{
    protected string $table = 'reviews';

    public function forProduct(int $productId): array
    {
        $stmt = $this->db->prepare(
            'SELECT r.*, u.full_name
             FROM reviews r
             INNER JOIN users u ON u.id = r.user_id
             WHERE r.product_id = :pid
             ORDER BY r.created_at DESC'
        );
        $stmt->execute(['pid' => $productId]);
        return $stmt->fetchAll();
    }

    public function create(int $productId, int $userId, int $rating, string $comment): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO reviews (product_id, user_id, rating, comment)
             VALUES (:pid, :uid, :rating, :comment)'
        );
        $stmt->execute([
            'pid'     => $productId,
            'uid'     => $userId,
            'rating'  => max(1, min(5, $rating)),
            'comment' => $comment,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function latestHighlights(int $limit = 3): array
    {
        $stmt = $this->db->prepare(
            'SELECT r.*, u.full_name, p.name AS product_name, p.slug AS product_slug
             FROM reviews r
             INNER JOIN users u ON u.id = r.user_id
             INNER JOIN products p ON p.id = r.product_id
             ORDER BY r.id DESC
             LIMIT :lim'
        );
        $stmt->bindValue('lim', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
