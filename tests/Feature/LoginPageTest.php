<?php

namespace Tests\Feature;

use Tests\TestCase;

class LoginPageTest extends TestCase
{
    public function test_login_page_is_available_at_login(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('action="'.route('login').'"', false);
    }

    public function test_registration_page_is_available_at_register(): void
    {
        $this->get('/register')
            ->assertOk()
            ->assertSee('action="'.route('register').'"', false);
    }
}
