<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static string getType(string $userAgent)
 */
class DeviceDetector extends Facade
{
    protected static function getFacadeAccessor()
    {
        return \App\Services\DeviceDetectorService::class;
    }
}
