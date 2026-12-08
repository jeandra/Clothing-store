<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Throwable;

class AddressService
{
    public function search(string $query, int $limit = 8): array
    {
        try {
            $response = Http::withHeaders(['User-Agent' => 'ARIA-Store/1.0'])
                ->get('https://nominatim.openstreetmap.org/search', [
                    'q' => $query,
                    'format' => 'jsonv2',
                    'addressdetails' => 1,
                    'countrycodes' => 'id',
                    'limit' => $limit,
                ]);

            if ($response->failed()) {
                return [];
            }

            $places = $response->json();
            $places = is_array($places) ? $places : ($response->json('data') ?? []);

            $results = [];

            foreach ($places as $place) {
                if (! is_array($place) || empty($place['display_name'])) {
                    continue;
                }

                $address = (array) ($place['address'] ?? []);

                $results[] = [
                    'label' => (string) $place['display_name'],
                    'address' => trim(implode(', ', array_filter([
                        $address['road'] ?? null,
                        $address['suburb'] ?? null,
                        $address['city'] ?? null,
                        $address['state'] ?? null,
                        $address['postcode'] ?? null,
                    ], fn ($value) => (bool) $value))),
                    'city' => $address['city'] ?? null,
                    'province' => $address['state'] ?? null,
                    'postal_code' => $address['postcode'] ?? null,
                ];
            }

            return array_values(array_slice($results, 0, max(1, $limit)));
        } catch (Throwable) {
            return [];
        }
    }
}
