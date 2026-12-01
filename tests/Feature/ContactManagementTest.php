<?php

namespace Tests\Feature;

use App\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_contacts_index_displays_existing_contacts(): void
    {
        Contact::create([
            'name' => 'Ram Sharma',
            'email' => 'ram@example.com',
        ]);

        $response = $this->get('/contacts');

        $response->assertOk();
        $response->assertSee('Contacts');
        $response->assertSee('Ram Sharma');
    }

    public function test_user_can_create_a_contact(): void
    {
        $response = $this->post('/contacts', [
            'name' => 'Hari',
            'email' => 'hari@example.com',
        ]);

        $response->assertRedirect('/contacts');
        $this->assertDatabaseHas('contacts', [
            'name' => 'Hari',
            'email' => 'hari@example.com',
        ]);
    }

    public function test_boost_browser_logs_route_accepts_get_requests(): void
    {
        $response = $this->get('/_boost/browser-logs');

        $response->assertOk();
    }
}
