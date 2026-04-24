<?php

namespace Tests\Feature;

use App\Models\Bestelling;
use App\Models\Gebruiker;
use App\Models\Gerecht;
use App\Models\GerechtHeeftBestelling;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegisterCheckoutTest extends TestCase
{
    use RefreshDatabase;

    protected Gebruiker $gebruiker;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
        $this->gebruiker = Gebruiker::findOrFail('1');
    }

    public function test_guest_cannot_access_register_index(): void
    {
        $this->get(route('register-index'))
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_employee_can_store_register_order(): void
    {
        $gerecht = Gerecht::firstOrFail();

        $this->actingAs($this->gebruiker)
            ->postJson('/register', [
                'orderItems' => [[
                    'id' => $gerecht->id,
                    'nummer' => $gerecht->nummer,
                    'naam' => $gerecht->naam,
                    'prijs' => $gerecht->prijs,
                    'quantity' => 3,
                    'opmerkingen' => [
                        ['opmerkingen' => 'oude opmerking'],
                    ],
                    'selectedOpmerking' => 'Geen opmerking',
                ]],
            ])
            ->assertOk()
            ->assertJson(['success' => 'Bestelling succesvol opgeslagen']);

        $bestelling = Bestelling::firstOrFail();

        $this->assertDatabaseHas('gerechten_heeft_bestellingen', [
            'bestelling' => $bestelling->id,
            'gerecht' => $gerecht->id,
            'deel' => 3,
            'opmerkingen' => null,
        ]);
    }

    public function test_register_order_can_store_new_text_note(): void
    {
        $gerecht = Gerecht::firstOrFail();

        $this->actingAs($this->gebruiker)
            ->postJson('/register', [
                'orderItems' => [[
                    'id' => $gerecht->id,
                    'nummer' => $gerecht->nummer,
                    'naam' => $gerecht->naam,
                    'prijs' => $gerecht->prijs,
                    'quantity' => 1,
                    'newOpmerking' => 'zonder ui',
                ]],
            ])
            ->assertOk();

        $this->assertDatabaseHas('gerechten_heeft_bestellingen', [
            'gerecht' => $gerecht->id,
            'deel' => 1,
            'opmerkingen' => 'zonder ui',
        ]);
    }

    public function test_register_order_requires_items(): void
    {
        $this->actingAs($this->gebruiker)
            ->postJson('/register', ['orderItems' => []])
            ->assertStatus(400)
            ->assertJsonStructure(['error' => ['orderItems']]);
    }
}
