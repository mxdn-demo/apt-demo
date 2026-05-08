<?php

namespace App\Http\Controllers;

use App\Services\MetricaService;

class GetByDateController extends Controller
{
    public function __construct(private MetricaService $metricaService)
    {
    }

    public function index()
    {
        $date = request('date', today()->toDateString());
        return ['result' => $this->metricaService->getByDate($date)];
    }
}
