<?php

declare(strict_types=1);

namespace App\Models;

class Brand extends BaseModel
{
    protected string $table = 'brands';

    public function allActive(): array
    {
        $sql = 'SELECT b.*, COUNT(p.id) AS product_count
                FROM brands b
                LEFT JOIN products p ON p.brand_id = b.id AND p.is_active = 1
                WHERE b.is_active = 1
                GROUP BY b.id
                ORDER BY b.sort_order ASC, b.name ASC';
        return $this->db->query($sql)->fetchAll();
    }

    public function allWithCounts(): array
    {
        $sql = 'SELECT b.*, COUNT(p.id) AS product_count
                FROM brands b
                LEFT JOIN products p ON p.brand_id = b.id
                GROUP BY b.id
                ORDER BY b.sort_order ASC, b.id ASC';
        return $this->db->query($sql)->fetchAll();
    }

    public function findBySlug(string $slug): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM brands WHERE slug = :slug LIMIT 1');
        $stmt->execute(['slug' => $slug]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO brands (name, name_ar, slug, logo_path, description, sort_order, is_active)
             VALUES (:name, :name_ar, :slug, :logo_path, :description, :sort_order, :is_active)'
        );
        $stmt->execute([
            'name'        => $data['name'],
            'name_ar'     => $data['name_ar'],
            'slug'        => $data['slug'],
            'logo_path'   => $data['logo_path'] ?? null,
            'description' => $data['description'] ?? null,
            'sort_order'  => (int) ($data['sort_order'] ?? 0),
            'is_active'   => (int) ($data['is_active'] ?? 1),
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE brands SET name = :name, name_ar = :name_ar, slug = :slug,
                    description = :description, sort_order = :sort_order, is_active = :is_active
             WHERE id = :id'
        );
        return $stmt->execute([
            'name'        => $data['name'],
            'name_ar'     => $data['name_ar'],
            'slug'        => $data['slug'],
            'description' => $data['description'] ?? null,
            'sort_order'  => (int) ($data['sort_order'] ?? 0),
            'is_active'   => (int) ($data['is_active'] ?? 1),
            'id'          => $id,
        ]);
    }
}
