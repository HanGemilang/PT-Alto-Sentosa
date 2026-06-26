<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    private Admin $admin;

    protected function setUp(): void
    {
        parent::setUp();

        // Create a default admin for testing
        $this->admin = Admin::create([
            'name' => 'Test Admin',
            'email' => 'admin@company.com',
            'password' => Hash::make('admin123'),
        ]);
    }

    /**
     * Test guest cannot access dashboard.
     */
    public function test_guest_cannot_access_dashboard(): void
    {
        $response = $this->get(route('admin.dashboard'));

        $response->assertRedirect(route('admin.login'));
        $response->assertSessionHas('error');
    }

    /**
     * Test guest can view login page.
     */
    public function test_guest_can_view_login_page(): void
    {
        $response = $this->get(route('admin.login'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.login');
    }

    /**
     * Test logged in admin is redirected to dashboard when visiting login page.
     */
    public function test_logged_in_admin_redirected_to_dashboard_from_login_page(): void
    {
        $response = $this->withSession([
            'admin_id' => $this->admin->id,
            'admin_name' => $this->admin->name,
        ])->get(route('admin.login'));

        $response->assertRedirect(route('admin.dashboard'));
    }

    /**
     * Test validation error on empty fields.
     */
    public function test_login_validation(): void
    {
        $response = $this->post(route('admin.login.submit'), [
            'email' => '',
            'password' => '',
        ]);

        $response->assertSessionHasErrors(['email', 'password']);
    }

    /**
     * Test login failure with wrong credentials.
     */
    public function test_login_failure(): void
    {
        $response = $this->post(route('admin.login.submit'), [
            'email' => 'admin@company.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error', 'Email atau password salah.');
        $response->assertSessionMissing('admin_id');
    }

    /**
     * Test login success with correct credentials.
     */
    public function test_login_success(): void
    {
        $response = $this->post(route('admin.login.submit'), [
            'email' => 'admin@company.com',
            'password' => 'admin123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $response->assertSessionHas('admin_id', $this->admin->id);
        $response->assertSessionHas('admin_name', $this->admin->name);
    }

    /**
     * Test logout clears session.
     */
    public function test_logout(): void
    {
        $response = $this->withSession([
            'admin_id' => $this->admin->id,
            'admin_name' => $this->admin->name,
        ])->post(route('admin.logout'));

        $response->assertRedirect(route('admin.login'));
        $response->assertSessionMissing('admin_id');
        $response->assertSessionMissing('admin_name');
    }
}
