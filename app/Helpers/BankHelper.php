<?php

namespace App\Helpers;

use Illuminate\Support\Collection;

class BankHelper
{
    public static function listBank()
    {
        $bankJson = file_get_contents(public_path('banks.json'));
        return json_decode($bankJson, true);
    }
    /**
     * Returns a collection of all countries with their code, name, and flag icon HTML.
     *
     * @return Collection
     */
    public static function banks(): Collection
    {
        return collect(self::listBank())->map(function ($item) {
            return (object) $item;
        });
    }

    /**
     * Find a country by its code.
     *
     * @param string $code
     * @return object|null
     */
    public static function findByCode(string $code): ?object
    {
        return self::banks()->firstWhere('code', strtoupper($code));
    }
}
