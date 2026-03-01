<?php

namespace App\Services;

use App\Models\Setting;

class ProfitService
{
    public function applyProfit(float $providerPrice): float
    {
        $setting = cache()->rememberForever('profit_setting', function () {
            return Setting::select('profit_type', 'profit_value')->first();
        });

        if (! $setting || ! $setting->profit_type || ! $setting->profit_value) {
            return $providerPrice;
        }

        return match ($setting->profit_type) {
            'percent' => $providerPrice + ($providerPrice * ($setting->profit_value / 100)),
            'fixed'   => $providerPrice + $setting->profit_value,
            default   => $providerPrice,
        };
    }
}