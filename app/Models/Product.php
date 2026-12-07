<?php

declare(strict_types=1);

namespace App\Models;

class Product extends BaseModel
{
    protected string $table = 'products';

    public function featured(int $limit = 6): array
    {
        $stmt = $this->db->prepare(
            'SELECT p.*, b.name AS brand_name, b.name_ar AS brand_name_ar, b.slug AS brand_slug,
                    COALESCE((SELECT AVG(r.rating) FROM reviews r WHERE r.product_id = p.id), 0) AS avg_rating,
                    (SELECT COUNT(*) FROM reviews r WHERE r.product_id = p.id) AS reviews_count
             FROM products p
             INNER JOIN brands b ON b.id = p.brand_id
             WHERE p.is_active = 1 AND p.is_featured = 1
             ORDER BY p.id DESC
             LIMIT :lim'
        );
        $stmt->bindValue('lim', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function latest(int $limit = 6): array
    {
        $stmt = $this->db->prepare(
            'SELECT p.*, b.name AS brand_name, b.name_ar AS brand_name_ar, b.slug AS brand_slug,
                    COALESCE((SELECT AVG(r.rating) FROM reviews r WHERE r.product_id = p.id), 0) AS avg_rating,
                    (SELECT COUNT(*) FROM reviews r WHERE r.product_id = p.id) AS reviews_count
             FROM products p
             INNER JOIN brands b ON b.id = p.brand_id
             WHERE p.is_active = 1
             ORDER BY p.arrived_at DESC, p.id DESC
             LIMIT :lim'
        );
        $stmt->bindValue('lim', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function paginate(array $filters, int $page = 1, int $perPage = 9): array
    {
        $where = ['p.is_active = 1'];
        $params = [];

        if (!empty($filters['q'])) {
            $where[] = '(p.name LIKE :q1 OR p.short_desc LIKE :q2 OR p.short_desc_en LIKE :q3 OR p.processor LIKE :q4 OR b.name LIKE :q5 OR b.name_ar LIKE :q6)';
            $term = '%' . $filters['q'] . '%';
            $params['q1'] = $term;
            $params['q2'] = $term;
            $params['q3'] = $term;
            $params['q4'] = $term;
            $params['q5'] = $term;
            $params['q6'] = $term;
        }

        if (!empty($filters['brand'])) {
            $where[] = 'b.slug = :brand';
            $params['brand'] = $filters['brand'];
        }

        if (!empty($filters['min_price']) && is_numeric($filters['min_price'])) {
            $where[] = 'p.price >= :min_price';
            $params['min_price'] = (float) $filters['min_price'];
        }

        if (!empty($filters['max_price']) && is_numeric($filters['max_price'])) {
            $where[] = 'p.price <= :max_price';
            $params['max_price'] = (float) $filters['max_price'];
        }

        if (!empty($filters['offers'])) {
            $where[] = 'p.old_price IS NOT NULL AND p.old_price > p.price';
        }

        if (!empty($filters['in_stock'])) {
            $where[] = 'p.stock > 0';
        }

        $orderBy = match ($filters['sort'] ?? 'newest') {
            'price_asc'  => 'p.price ASC',
            'price_desc' => 'p.price DESC',
            'featured'   => 'p.is_featured DESC, p.id DESC',
            default      => 'p.arrived_at DESC, p.id DESC',
        };

        $whereSql = implode(' AND ', $where);

        $countSql = "SELECT COUNT(*) FROM products p INNER JOIN brands b ON b.id = p.brand_id WHERE {$whereSql}";
        $countStmt = $this->db->prepare($countSql);
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $totalPages = max(1, (int) ceil($total / $perPage));
        $page = max(1, min($page, $totalPages));
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT p.*, b.name AS brand_name, b.name_ar AS brand_name_ar, b.slug AS brand_slug,
                       COALESCE((SELECT AVG(r.rating) FROM reviews r WHERE r.product_id = p.id), 0) AS avg_rating,
                       (SELECT COUNT(*) FROM reviews r WHERE r.product_id = p.id) AS reviews_count
                FROM products p
                INNER JOIN brands b ON b.id = p.brand_id
                WHERE {$whereSql}
                ORDER BY {$orderBy}
                LIMIT {$perPage} OFFSET {$offset}";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return [
            'items'       => $stmt->fetchAll(),
            'total'       => $total,
            'page'        => $page,
            'per_page'    => $perPage,
            'total_pages' => $totalPages,
        ];
    }

    public function findBySlug(string $slug): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT p.*, b.name AS brand_name, b.name_ar AS brand_name_ar, b.slug AS brand_slug
             FROM products p
             INNER JOIN brands b ON b.id = p.brand_id
             WHERE p.slug = :slug
             LIMIT 1'
        );
        $stmt->execute(['slug' => $slug]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findManyByIds(array $ids): array
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids), fn($id) => $id > 0)));
        if (empty($ids)) {
            return [];
        }
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $sql = "SELECT p.*, b.name AS brand_name, b.name_ar AS brand_name_ar, b.slug AS brand_slug
                FROM products p
                INNER JOIN brands b ON b.id = p.brand_id
                WHERE p.id IN ({$placeholders})";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($ids);
        return $stmt->fetchAll();
    }

    public function related(int $brandId, int $excludeId, int $limit = 4): array
    {
        $stmt = $this->db->prepare(
            'SELECT p.*, b.name AS brand_name, b.name_ar AS brand_name_ar, b.slug AS brand_slug
             FROM products p
             INNER JOIN brands b ON b.id = p.brand_id
             WHERE p.is_active = 1 AND p.brand_id = :brand_id AND p.id <> :exclude_id
             ORDER BY p.id DESC
             LIMIT :lim'
        );
        $stmt->bindValue('brand_id', $brandId, \PDO::PARAM_INT);
        $stmt->bindValue('exclude_id', $excludeId, \PDO::PARAM_INT);
        $stmt->bindValue('lim', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function allForAdmin(?string $q = null): array
    {
        $sql = 'SELECT p.*, b.name AS brand_name, b.name_ar AS brand_name_ar
                FROM products p
                INNER JOIN brands b ON b.id = p.brand_id';
        $params = [];
        if ($q !== null && $q !== '') {
            $sql .= ' WHERE p.name LIKE :q1 OR b.name LIKE :q2';
            $params['q1'] = '%' . $q . '%';
            $params['q2'] = '%' . $q . '%';
        }
        $sql .= ' ORDER BY p.id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function create(array $data): int
    {
        $slug = $this->uniqueSlug($data['name']);
        $stmt = $this->db->prepare(
            'INSERT INTO products
             (brand_id, name, slug, short_desc, short_desc_en, description, description_en, price, old_price, stock,
              ram, storage, screen, camera, battery, processor, image_path, is_featured, is_active, arrived_at)
             VALUES
             (:brand_id, :name, :slug, :short_desc, :short_desc_en, :description, :description_en, :price, :old_price, :stock,
              :ram, :storage, :screen, :camera, :battery, :processor, :image_path, :is_featured, :is_active, :arrived_at)'
        );
        $stmt->execute([
            'brand_id'       => (int) $data['brand_id'],
            'name'           => $data['name'],
            'slug'           => $slug,
            'short_desc'     => $data['short_desc'] ?: ($data['short_desc_en'] ?? ''),
            'short_desc_en'  => $data['short_desc_en'] ?? $data['short_desc'],
            'description'    => $data['description'] ?? ($data['description_en'] ?? ''),
            'description_en' => $data['description_en'] ?? ($data['description'] ?? ''),
            'price'          => (float) $data['price'],
            'old_price'      => !empty($data['old_price']) ? (float) $data['old_price'] : null,
            'stock'          => (int) $data['stock'],
            'ram'            => $data['ram'],
            'storage'        => $data['storage'],
            'screen'         => $data['screen'],
            'camera'         => $data['camera'],
            'battery'        => $data['battery'],
            'processor'      => $data['processor'],
            'image_path'     => $data['image_path'],
            'is_featured'    => !empty($data['is_featured']) ? 1 : 0,
            'is_active'      => isset($data['is_active']) ? (int) $data['is_active'] : 1,
            'arrived_at'     => !empty($data['arrived_at']) ? $data['arrived_at'] : date('Y-m-d'),
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE products SET
                brand_id = :brand_id,
                name = :name,
                short_desc = :short_desc,
                short_desc_en = :short_desc_en,
                description = :description,
                description_en = :description_en,
                price = :price,
                old_price = :old_price,
                stock = :stock,
                ram = :ram,
                storage = :storage,
                screen = :screen,
                camera = :camera,
                battery = :battery,
                processor = :processor,
                image_path = :image_path,
                is_featured = :is_featured,
                is_active = :is_active,
                arrived_at = :arrived_at
             WHERE id = :id'
        );
        return $stmt->execute([
            'brand_id'       => (int) $data['brand_id'],
            'name'           => $data['name'],
            'short_desc'     => $data['short_desc'] ?: ($data['short_desc_en'] ?? ''),
            'short_desc_en'  => $data['short_desc_en'] ?? $data['short_desc'],
            'description'    => $data['description'] ?? ($data['description_en'] ?? ''),
            'description_en' => $data['description_en'] ?? ($data['description'] ?? ''),
            'price'          => (float) $data['price'],
            'old_price'      => !empty($data['old_price']) ? (float) $data['old_price'] : null,
            'stock'          => (int) $data['stock'],
            'ram'            => $data['ram'],
            'storage'        => $data['storage'],
            'screen'         => $data['screen'],
            'camera'         => $data['camera'],
            'battery'        => $data['battery'],
            'processor'      => $data['processor'],
            'image_path'     => $data['image_path'],
            'is_featured'    => !empty($data['is_featured']) ? 1 : 0,
            'is_active'      => !empty($data['is_active']) ? 1 : 0,
            'arrived_at'     => !empty($data['arrived_at']) ? $data['arrived_at'] : date('Y-m-d'),
            'id'             => $id,
        ]);
    }

    public function lowStock(int $threshold = 6): array
    {
        $stmt = $this->db->prepare(
            'SELECT p.*, b.name AS brand_name, b.name_ar AS brand_name_ar
             FROM products p
             INNER JOIN brands b ON b.id = p.brand_id
             WHERE p.stock <= :th
             ORDER BY p.stock ASC'
        );
        $stmt->execute(['th' => $threshold]);
        return $stmt->fetchAll();
    }

    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM products')->fetchColumn();
    }

    private function uniqueSlug(string $name): string
    {
        $base = slugify($name);
        $slug = $base;
        $i = 2;
        while (true) {
            $stmt = $this->db->prepare('SELECT COUNT(*) FROM products WHERE slug = :slug');
            $stmt->execute(['slug' => $slug]);
            if ((int) $stmt->fetchColumn() === 0) {
                return $slug;
            }
            $slug = $base . '-' . $i++;
        }
    }
}
