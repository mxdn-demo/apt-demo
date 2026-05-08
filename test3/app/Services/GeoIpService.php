<?php

namespace App\Services;

use GeoIp2\Database\Reader;

class GeoIpService
{
    private Reader $reader;

    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        $this->reader = new Reader(
            storage_path(config('services.geoip.db_file'))
        );
    }

    public function city(string $ipAddress)
    {
        try {
            return $this->reader->city($ipAddress);
        } catch (\Throwable $e) {}
        return null;
    }

}
