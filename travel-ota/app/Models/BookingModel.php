<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class BookingModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function create(array $data): int
    {
        $sql = 'INSERT INTO bookings
            (booking_reference, package_id, travel_date, adults, children, infants, total_price, customer_name, email, phone, special_request, status)
            VALUES
            (:booking_reference, :package_id, :travel_date, :adults, :children, :infants, :total_price, :customer_name, :email, :phone, :special_request, :status)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($data);

        return (int) $this->db->lastInsertId();
    }

    public function generateReference(): string
    {
        $prefix = 'ZT' . date('Ymd');
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM bookings WHERE booking_reference LIKE :prefix');
        $stmt->execute([':prefix' => $prefix . '%']);
        $count = (int) $stmt->fetchColumn() + 1;
        return $prefix . str_pad((string) $count, 3, '0', STR_PAD_LEFT);
    }

    public function stats(): array
    {
        return [
            'bookings' => (int) $this->db->query('SELECT COUNT(*) FROM bookings')->fetchColumn(),
            'revenue' => (float) $this->db->query("SELECT COALESCE(SUM(total_price),0) FROM bookings WHERE status IN ('confirmed','completed')")->fetchColumn(),
            'packages' => (int) $this->db->query('SELECT COUNT(*) FROM packages')->fetchColumn(),
        ];
    }

    public function recent(int $limit = 10): array
    {
        $stmt = $this->db->prepare('SELECT b.*, p.title FROM bookings b JOIN packages p ON p.id = b.package_id ORDER BY b.created_at DESC LIMIT :limit');
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
