<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Cache;
use App\Core\Database;
use PDO;

class PackageModel
{
    private PDO $db;
    private Cache $cache;

    public function __construct()
    {
        $this->db = Database::connection();
        $this->cache = new Cache();
    }

    public function featured(int $limit = 6): array
    {
        return $this->cache->remember("featured_{$limit}", function () use ($limit): array {
            $stmt = $this->db->prepare(
                'SELECT p.*, d.name AS destination_name, AVG(r.rating) AS avg_rating
                 FROM packages p
                 JOIN destinations d ON d.id = p.destination_id
                 LEFT JOIN reviews r ON r.package_id = p.id
                 WHERE p.status = :status
                 GROUP BY p.id
                 ORDER BY p.created_at DESC
                 LIMIT :limit'
            );
            $stmt->bindValue(':status', 'active');
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll();
        });
    }

    public function allWithFilters(array $filters = []): array
    {
        $sql = 'SELECT p.*, d.name AS destination_name, AVG(r.rating) AS avg_rating
                FROM packages p
                JOIN destinations d ON d.id = p.destination_id
                LEFT JOIN reviews r ON r.package_id = p.id
                WHERE p.status = :status';
        $params = [':status' => 'active'];

        if (!empty($filters['destination_id'])) {
            $sql .= ' AND p.destination_id = :destination_id';
            $params[':destination_id'] = (int) $filters['destination_id'];
        }
        if (!empty($filters['max_budget'])) {
            $sql .= ' AND p.adult_price <= :max_budget';
            $params[':max_budget'] = (float) $filters['max_budget'];
        }
        if (!empty($filters['duration_days'])) {
            $sql .= ' AND p.duration_days = :duration_days';
            $params[':duration_days'] = (int) $filters['duration_days'];
        }
        if (!empty($filters['theme'])) {
            $sql .= ' AND p.theme = :theme';
            $params[':theme'] = $filters['theme'];
        }

        $sql .= ' GROUP BY p.id ';
        $sort = $filters['sort'] ?? 'popular';
        $sql .= match ($sort) {
            'price_asc' => 'ORDER BY p.adult_price ASC',
            'price_desc' => 'ORDER BY p.adult_price DESC',
            default => 'ORDER BY p.popularity_score DESC, p.created_at DESC',
        };

        $cacheKey = "packages_" . md5(json_encode($filters));
        return $this->cache->remember($cacheKey, function () use ($sql, $params): array {
            $stmt = $this->db->prepare($sql);
            foreach ($params as $key => $value) {
                $type = is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR;
                $stmt->bindValue($key, $value, $type);
            }
            $stmt->execute();
            return $stmt->fetchAll();
        });
    }

    public function findBySlug(string $slug): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT p.*, d.name AS destination_name, d.country, d.map_embed_url
             FROM packages p
             JOIN destinations d ON d.id = p.destination_id
             WHERE p.slug = :slug LIMIT 1'
        );
        $stmt->execute([':slug' => $slug]);
        $package = $stmt->fetch();
        return $package ?: null;
    }

    public function images(int $packageId): array
    {
        $stmt = $this->db->prepare('SELECT image_path, alt_text FROM package_images WHERE package_id = :id ORDER BY sort_order');
        $stmt->execute([':id' => $packageId]);
        return $stmt->fetchAll();
    }

    public function itinerary(int $packageId): array
    {
        $stmt = $this->db->prepare('SELECT day_number, title, description FROM package_itinerary WHERE package_id = :id ORDER BY day_number');
        $stmt->execute([':id' => $packageId]);
        return $stmt->fetchAll();
    }

    public function listItems(string $table, int $packageId): array
    {
        $stmt = $this->db->prepare("SELECT item_text FROM {$table} WHERE package_id = :id ORDER BY id");
        $stmt->execute([':id' => $packageId]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}
