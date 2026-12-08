<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CheckoutAddressTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_open_address_search(): void
    {
        $this->get('/checkout/addresses?q=Bandung')->assertRedirect('/login');
    }

    public function test_address_search_returns_mapped_results(): void
    {
        Http::fake([
            'nominatim.openstreetmap.org/*' => Http::response([
                [
                    'place_id' => 31757453,
                    'display_name' => 'Jalan Braga, Bandung, Jawa Barat, 40123, Indonesia',
                    'lat' => '-6.89',
                    'lon' => '107.60',
                    'address' => [
                        'road' => 'Jalan Braga',
                        'suburb' => 'Braga',
                        'city' => 'Bandung',
                        'state' => 'Jawa Barat',
                        'postcode' => '40123',
                    ],
                ],
            ]),
        ]);

        $response = $this->actingAs(User::factory()->create())
            ->getJson('/checkout/addresses?q=Jalan%20Braga');

        $response->assertOk()->assertJsonStructure([
            'data' => [
                ['label', 'address', 'city', 'province', 'postal_code'],
            ],
        ]);

        $this->assertNotEmpty($response->json('data'));
    }

    public function test_address_search_maps_results_with_missing_optional_fields(): void
    {
        Http::fake([
            'nominatim.openstreetmap.org/*' => Http::response([
                [
                    'place_id' => 123,
                    'display_name' => 'Gedung, Bandung, Jawa Barat, 40123, Indonesia',
                    'lat' => '-6.89',
                    'lon' => '107.60',
                    'address' => [
                        'city' => 'Bandung',
                        'state' => 'Jawa Barat',
                        'postcode' => '40123',
                    ],
                ],
            ]),
        ]);

        $response = $this->actingAs(User::factory()->create())
            ->getJson('/checkout/addresses?q=Gedung');

        $response->assertOk()->assertJsonStructure([
            'data' => [
                ['label', 'address', 'city', 'province', 'postal_code'],
            ],
        ]);

        $data = $response->json('data');
        $this->assertNotEmpty($data);
        $this->assertSame('Gedung, Bandung, Jawa Barat, 40123, Indonesia', $data[0]['label']);
        $this->assertSame('Bandung', $data[0]['city']);
    }

    public function test_address_search_returns_empty_data_when_nominatim_fails(): void
    {
        Http::fake([
            'nominatim.openstreetmap.org/*' => Http::response([], 500),
        ]);

        $this->actingAs(User::factory()->create())
            ->getJson('/checkout/addresses?q=Jalan%20Braga')
            ->assertOk()
            ->assertJson(['data' => []]);
    }

    public function test_address_search_requires_minimum_query_length(): void
    {
        $this->actingAs(User::factory()->create())
            ->getJson('/checkout/addresses?q=a')
            ->assertStatus(422);

        $this->actingAs(User::factory()->create())
            ->getJson('/checkout/addresses')
            ->assertStatus(422);
    }
}
