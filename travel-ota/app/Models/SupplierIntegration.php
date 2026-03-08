<?php

declare(strict_types=1);

namespace App\Models;

class SupplierIntegration
{
    public function importPackagesFromApi(string $supplierName): array
    {
        // Placeholder: connect to supplier endpoint, transform payload, save into supplier_packages.
        return ['supplier' => $supplierName, 'imported' => 0, 'status' => 'queued'];
    }

    public function syncPackagesCron(): void
    {
        // Placeholder for cron-based delta sync.
    }

    public function bookExternalPackage(array $bookingData): array
    {
        // Placeholder: call supplier booking API and persist supplier_bookings.
        return ['success' => false, 'message' => 'Supplier booking integration not configured'];
    }
}
