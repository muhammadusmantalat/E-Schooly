<?php

namespace App\Support;

class Currency
{
    /**
     * ISO country code => ISO currency code
     */
    public const COUNTRY_MAP = [
        'AF' => 'AFN',
        'PK' => 'PKR',
    ];

    public static function forCountry(?string $country, ?string $fallback = 'AFN'): string
    {
        $code = strtoupper(trim((string) $country));

        return self::COUNTRY_MAP[$code] ?? ($fallback ?: 'AFN');
    }

    public static function resolve(?string $currency, ?string $country = null): string
    {
        $currency = strtoupper(trim((string) $currency));

        if ($currency !== '' && in_array($currency, array_values(self::COUNTRY_MAP), true)) {
            return $currency;
        }

        return self::forCountry($country, $currency !== '' ? $currency : 'AFN');
    }
}
