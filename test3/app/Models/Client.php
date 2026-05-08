<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property string $ip
 * @property int $country
 * @property string $device
 * @property string $user_agent
 */
class Client extends Model
{
    protected $table = 'clients';

    public function getIp()
    {
        return long2ip($this->ip);
    }

    public function setIp($ip)
    {
        $this->ip = ip2long($ip);
    }
}
