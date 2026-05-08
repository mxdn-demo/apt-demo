<?php

namespace App\Console\Commands;

use App\Services\CurrencyService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:sync-currencies')]
#[Description('Загрузка текущих курсов в БД')]
class SyncCurrencies extends Command
{

    public function __construct(private CurrencyService $currencyService)
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->currencyService->sync();
    }
}
