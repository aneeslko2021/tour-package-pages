<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\BaseController;
use App\Models\PackageModel;

class PackageController extends BaseController
{
    public function index(): void
    {
        $model = new PackageModel();
        $filters = [
            'destination_id' => $_GET['destination_id'] ?? null,
            'max_budget' => $_GET['max_budget'] ?? null,
            'duration_days' => $_GET['duration_days'] ?? null,
            'theme' => $_GET['theme'] ?? null,
            'sort' => $_GET['sort'] ?? 'popular',
        ];
        $packages = $model->allWithFilters($filters);
        $this->render('packages/index', ['packages' => $packages, 'filters' => $filters]);
    }

    public function show(string $slug): void
    {
        $model = new PackageModel();
        $package = $model->findBySlug($slug);
        if (!$package) {
            http_response_code(404);
            echo 'Package not found';
            return;
        }

        $this->render('packages/details', [
            'package' => $package,
            'images' => $model->images((int) $package['id']),
            'itinerary' => $model->itinerary((int) $package['id']),
            'inclusions' => $model->listItems('package_inclusions', (int) $package['id']),
            'exclusions' => $model->listItems('package_exclusions', (int) $package['id']),
        ]);
    }
}
