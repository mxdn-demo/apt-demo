<?php

namespace App\Http\Controllers;

use App\Services\MetricaService;

class MetricaController extends Controller
{
    public function __construct(private MetricaService $metricaService)
    {
    }

    public function index()
    {
        $this->metricaService->add();
        return ['ok' => true];
    }
}
