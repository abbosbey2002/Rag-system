<?php

namespace Tests\Feature\Modules\Admin;

use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    public function test_login_page_is_reachable(): void
    {
        $response = $this->get('/admin/login');

        $response->assertOk();
    }

    public function test_admin_dashboard_redirects_guest_to_login(): void
    {
        $response = $this->get('/admin');

        $response->assertRedirect(route('admin.login'));
    }
}
