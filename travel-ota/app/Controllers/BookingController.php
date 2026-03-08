<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\BaseController;
use App\Models\BookingModel;

use function sanitize_input;
use function validate_csrf;

class BookingController extends BaseController
{
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['error' => 'Method not allowed'], 405);
            return;
        }

        if (!validate_csrf($_POST['_csrf'] ?? null)) {
            $this->json(['error' => 'Invalid CSRF token'], 422);
            return;
        }

        $adults = max(1, (int) ($_POST['adults'] ?? 1));
        $children = max(0, (int) ($_POST['children'] ?? 0));
        $infants = max(0, (int) ($_POST['infants'] ?? 0));

        $model = new BookingModel();
        $reference = $model->generateReference();

        $payload = [
            ':booking_reference' => $reference,
            ':package_id' => (int) ($_POST['package_id'] ?? 0),
            ':travel_date' => sanitize_input($_POST['travel_date'] ?? ''),
            ':adults' => $adults,
            ':children' => $children,
            ':infants' => $infants,
            ':total_price' => (float) ($_POST['total_price'] ?? 0),
            ':customer_name' => sanitize_input($_POST['customer_name'] ?? ''),
            ':email' => filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL),
            ':phone' => sanitize_input($_POST['phone'] ?? ''),
            ':special_request' => sanitize_input($_POST['special_request'] ?? ''),
            ':status' => 'pending',
        ];

        $bookingId = $model->create($payload);
        $this->json([
            'success' => true,
            'booking_id' => $bookingId,
            'booking_reference' => $reference,
            'message' => 'Booking submitted successfully',
        ], 201);
    }
}
