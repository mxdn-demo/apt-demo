<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \GeoIp2\Model\City city(string $ipAddress)
 */
class GeoIP extends Facade
{
    protected static function getFacadeAccessor()
    {
        return \App\Services\GeoIpService::class;
    }
}
