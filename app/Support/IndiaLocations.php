<?php

namespace App\Support;

use RuntimeException;

class IndiaLocations
{
    /** @var array<string, list<string>>|null */
    private static ?array $locations = null;

    /** @return array<string, list<string>> */
    public static function all(): array
    {
        if (self::$locations !== null) {
            return self::$locations;
        }

        $path = resource_path('data/india-cities.json');
        $locations = json_decode((string) file_get_contents($path), true);

        if (! is_array($locations)) {
            throw new RuntimeException('The India state and city dataset could not be loaded.');
        }

        return self::$locations = $locations;
    }

    /** @return list<string> */
    public static function states(): array
    {
        return array_keys(self::all());
    }

    /** @return list<string> */
    public static function citiesFor(?string $state): array
    {
        return self::all()[$state ?? ''] ?? [];
    }
}
