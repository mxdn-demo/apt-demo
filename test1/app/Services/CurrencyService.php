<?php

namespace App\Services;

use App\Models\Currency;
use Illuminate\Support\Facades\Http;
use Illuminate\Container\Attributes\Singleton;

#[Singleton]
class CurrencyService
{
    public function sync()
    {
        $response = Http::get('https://open.er-api.com/v6/latest/' . config('services.currency.default'));
        if ($response->successful()) {
            $data = $response->json('rates');
            $currency = new Currency();
            $currency->amd = $data['AMD'];
            $currency->kzt = $data['KZT'];
            $currency->usd = $data['USD'];
            $currency->eur = $data['EUR'];

            $currency->save();
        }
    }
}
