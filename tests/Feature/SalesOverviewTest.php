<?php

namespace Tests\Feature;

use App\Models\Gebruiker;
use App\Models\Gerecht;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SalesOverviewTest extends TestCase
{
    use RefreshDatabase;

    protected Gebruiker $gebruiker;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
        $this->gebruiker = Gebruiker::findOrFail('1');
    }

    public function test_sales_overview_returns_orders_for_date_range(): void
    {
        $gerecht = Gerecht::firstOrFail();

        $this->actingAs($this->gebruiker)
            ->postJson('/register', [
                'orderItems' => [[
                    'id' => $gerecht->id,
                    'nummer' => $gerecht->nummer,
                    'naam' => $gerecht->naam,
                    'prijs' => $gerecht->prijs,
                    'quantity' => 2,
                ]],
            ])
            ->assertOk();

        $this->actingAs($this->gebruiker)
            ->postJson('/api/sales', [
                'startDate' => now()->toDateString(),
                'endDate' => now()->toDateString(),
            ])
            ->assertOk()
            ->assertJsonPath('0.gerechten.0.naam', $gerecht->naam)
            ->assertJsonPath('0.gerechten.0.aantal', 2)
            ->assertJsonPath('0.totaal', $gerecht->prijs * 2);
    }

    public function test_sales_overview_validates_date_range(): void
    {
        $this->actingAs($this->gebruiker)
            ->postJson('/api/sales', [
                'startDate' => now()->toDateString(),
                'endDate' => now()->subDay()->toDateString(),
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['endDate']);
    }
}
