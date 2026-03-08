<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\BaseController;
use App\Models\PackageModel;

class HomeController extends BaseController
{
    public function index(): void
    {
        $packageModel = new PackageModel();
        $featured = $packageModel->featured();
        $this->render('home/index', ['featured' => $featured]);
    }
}
