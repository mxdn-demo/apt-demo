<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property float $usd
 * @property float $eur
 * @property float $kzt
 * @property float $amd
 */
class Currency extends Model
{
    protected $table = 'currencies';
}
