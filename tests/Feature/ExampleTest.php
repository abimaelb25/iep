<?php
namespace Tests\Feature;
use Tests\TestCase;
class ExampleTest extends TestCase
{
    public function test_institution_is_public_and_has_no_credentials(): void
    {
        $this->getJson('/api/v1/institution')->assertOk()
            ->assertJsonPath('data.acronym', 'IEP')
            ->assertJsonPath('data.cnpj', '23156084000152')
            ->assertHeader('X-Content-Type-Options', 'nosniff');
    }
    public function test_home_renders_the_institution(): void
    {
        $this->withoutVite()->get('/')->assertOk()->assertSee('Instituto EstudeJÁ');
    }
    public function test_business_routes_are_not_exposed_before_authentication_module(): void
    {
        $this->getJson('/api/v1/tenants')->assertNotFound();
    }
}
