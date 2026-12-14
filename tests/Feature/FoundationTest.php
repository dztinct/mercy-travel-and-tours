<?php

namespace Tests\Feature;

use Illuminate\Support\Env;
use Tests\TestCase;

class FoundationTest extends TestCase
{
    public function test_admin_requires_authentication_and_has_a_login_page(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk();
    }

    public function test_public_registration_is_unavailable(): void
    {
        foreach (['/register', '/admin/register', '/de/register'] as $path) {
            $this->get($path)->assertNotFound();
            $this->post($path)->assertNotFound();
        }
    }

    public function test_private_reference_files_have_no_public_routes(): void
    {
        foreach ([
            '/docs/client-assets/flyer-english-1.jpeg',
            '/docs/client-assets/flyer-english-2.jpeg',
            '/docs/client-assets/flyer-german.jpeg',
            '/docs/client-assets/secondary-school-excursion.pdf',
            '/storage/docs/client-assets/secondary-school-excursion.pdf',
            '/.env',
        ] as $path) {
            $response = $this->get($path);

            $this->assertContains($response->status(), [403, 404], $path);
        }
    }

    public function test_whatsapp_requires_explicit_verification_even_when_a_number_is_set(): void
    {
        $environment = Env::getRepository();
        $originalNumber = $environment->get('MERCY_WHATSAPP_NUMBER');
        $originalVerified = $environment->get('MERCY_WHATSAPP_VERIFIED');

        try {
            $environment->set('MERCY_WHATSAPP_NUMBER', '+491234567890');
            $environment->set('MERCY_WHATSAPP_VERIFIED', 'false');
            $config = require config_path('mercy-travel.php');

            $this->assertNull($config['whatsapp']['number']);

            $environment->set('MERCY_WHATSAPP_VERIFIED', 'true');
            $config = require config_path('mercy-travel.php');

            $this->assertSame('+491234567890', $config['whatsapp']['number']);
        } finally {
            $originalNumber === null
                ? $environment->clear('MERCY_WHATSAPP_NUMBER')
                : $environment->set('MERCY_WHATSAPP_NUMBER', $originalNumber);
            $originalVerified === null
                ? $environment->clear('MERCY_WHATSAPP_VERIFIED')
                : $environment->set('MERCY_WHATSAPP_VERIFIED', $originalVerified);
        }
    }
}
