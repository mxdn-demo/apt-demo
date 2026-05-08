<?php

namespace App\Services;

use Detection\MobileDetect;

class DeviceDetectorService
{
    private MobileDetect $detector;

    public function __construct()
    {
        $this->detector = new MobileDetect();
    }

    public function getType(string $userAgent)
    {
        $this->detector->setUserAgent($userAgent);
        if ($this->detector->isTablet()) {
            return 'tablet';
        }elseif ($this->detector->isMobile()) {
            return 'mobile';
        } else {
            return 'computer';
        }
    }
}
