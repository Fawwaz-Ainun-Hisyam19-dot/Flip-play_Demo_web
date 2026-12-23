<?php

namespace Tests\Feature;

use Tests\TestCase;

class FlipPlayModul6FrontendTest extends TestCase
{
    public function test_all_frontend_pages_return_200_and_contain_api_integration(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('FlipPlay');
        $this->get('/login')->assertStatus(200)->assertSee('/api/auth/login');
        $this->get('/register')->assertStatus(200)->assertSee('/api/auth/register');
        $this->get('/collections')->assertStatus(200)->assertSee('apiFetch');
        $this->get('/creator-studio')->assertStatus(200)->assertSee('FormData');
        $this->get('/media/1')->assertStatus(200)->assertSee('/media/');
    }
}
