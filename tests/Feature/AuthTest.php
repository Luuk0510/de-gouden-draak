<?php

namespace Tests\Feature;

use App\Models\Gebruiker;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_login_page_can_be_rendered(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Medewerker Nummer')
            ->assertSee('Wachtwoord');
    }

    public function test_employee_can_log_in_with_legacy_credentials(): void
    {
        $this->post(route('login'), [
            'gebruikersnaam' => '1',
            'wachtwoord' => 'test',
        ])
            ->assertRedirect(route('register-index'));

        $this->assertAuthenticatedAs(Gebruiker::find('1'));
    }

    public function test_invalid_login_shows_error_message(): void
    {
        $this->from(route('login'))
            ->post(route('login'), [
                'gebruikersnaam' => '1',
                'wachtwoord' => 'verkeerd',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHas('login_error', 'Onbekende combinatie medewerker nummer en wachtwoord');

        $this->assertGuest();
    }
}
