<?php

namespace Tests\Feature;

use App\Livewire\Admin\AdminAccount;
use App\Livewire\Admin\AdminLogin;
use App\Livewire\Admin\AdminSettings;
use App\Models\Article;
use App\Models\Gallery;
use App\Models\Partner;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\TourPackage;
use App\Models\User;
use App\Services\SecurityRecoveryService;
use Database\Seeders\HostingCatalogSyncSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;
use Tests\TestCase;

class AdminSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_page_does_not_expose_default_credentials(): void
    {
        $response = $this->get('/admin/login');

        $response->assertStatus(200);
        $response->assertDontSee('admin@airlanggatravel.com');
        $response->assertDontSee('password123');
        $response->assertDontSee('Default Credential');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }

    public function test_public_homepage_does_not_link_to_admin_portal(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertDontSee('Admin Login');
    }

    public function test_authenticated_admin_is_redirected_away_from_login_page(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get('/admin/login')
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_unauthenticated_user_cannot_access_admin_account_page(): void
    {
        $this->get('/admin/account')
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_login_rate_limits_after_five_failed_attempts(): void
    {
        RateLimiter::clear('ops@airlanggatravel.com|127.0.0.1');
        RateLimiter::clear('admin-login-ip:127.0.0.1');

        User::factory()->create([
            'email' => 'ops@airlanggatravel.com',
            'password' => Hash::make('Str0ngSecretPass!'),
        ]);

        for ($i = 0; $i < 5; $i++) {
            Livewire::test(AdminLogin::class)
                ->set('email', 'ops@airlanggatravel.com')
                ->set('password', 'wrong-password')
                ->call('login')
                ->assertSet('password', '')
                ->assertSet('errorMessage', 'Email atau password salah. Silakan coba lagi.');
        }

        // 6th attempt must be blocked even with the correct password
        Livewire::test(AdminLogin::class)
            ->set('email', 'ops@airlanggatravel.com')
            ->set('password', 'Str0ngSecretPass!')
            ->call('login')
            ->assertSee('Terlalu banyak percobaan login gagal');

        $this->assertGuest();
    }

    public function test_admin_can_update_profile_email_and_password_with_current_password_check(): void
    {
        $admin = User::factory()->create([
            'name' => 'Old Admin',
            'email' => 'oldadmin@airlanggatravel.com',
            'password' => Hash::make('OldPass12345'),
        ]);

        $this->actingAs($admin);

        $this->get('/admin/account')->assertStatus(200);

        // Wrong current password must fail save
        Livewire::test(AdminAccount::class)
            ->set('name', 'New Admin')
            ->set('email', 'newadmin@airlanggatravel.com')
            ->set('currentPassword', 'wrong-pass')
            ->call('saveAccount')
            ->assertHasErrors(['currentPassword']);

        $this->assertSame('oldadmin@airlanggatravel.com', $admin->fresh()->email);

        // Valid current password updates name & email (leaving newPassword blank keeps password)
        Livewire::test(AdminAccount::class)
            ->set('name', 'New Admin')
            ->set('email', 'newadmin@airlanggatravel.com')
            ->set('currentPassword', 'OldPass12345')
            ->call('saveAccount')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'name' => 'New Admin',
            'email' => 'newadmin@airlanggatravel.com',
        ]);
        $this->assertTrue(Hash::check('OldPass12345', $admin->fresh()->password));

        // Weak password is rejected
        Livewire::test(AdminAccount::class)
            ->set('currentPassword', 'OldPass12345')
            ->set('newPassword', 'short')
            ->set('newPassword_confirmation', 'short')
            ->call('saveAccount')
            ->assertHasErrors(['newPassword']);

        // Simulate another active DB session belonging to same user
        config(['session.driver' => 'database']);
        DB::table('sessions')->insert([
            'id' => 'attacker-session-id',
            'user_id' => $admin->id,
            'ip_address' => '198.51.100.1',
            'user_agent' => 'AttackerBrowser',
            'payload' => base64_encode('test'),
            'last_activity' => time(),
        ]);

        // Valid password change updates hash and clears other sessions
        Livewire::test(AdminAccount::class)
            ->set('currentPassword', 'OldPass12345')
            ->set('newPassword', 'NewSuperSecure99')
            ->set('newPassword_confirmation', 'NewSuperSecure99')
            ->call('saveAccount')
            ->assertHasNoErrors();

        $this->assertTrue(Hash::check('NewSuperSecure99', $admin->fresh()->password));
        $this->assertDatabaseMissing('sessions', ['id' => 'attacker-session-id']);
    }

    public function test_settings_reject_javascript_urls_and_layout_sanitizes_stored_urls(): void
    {
        $admin = User::factory()->create();
        $this->actingAs($admin);

        Livewire::test(AdminSettings::class)
            ->set('whatsappNumber', '6281233020117')
            ->set('googleMapsUrl', 'javascript:alert(1)')
            ->call('saveSettings')
            ->assertHasErrors(['googleMapsUrl']);

        SiteSetting::set('google_maps_url', 'javascript:alert(1)');

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertDontSee('javascript:alert(1)');
    }

    public function test_security_recovery_service_restores_defaced_settings_and_preserves_custom_ones(): void
    {
        SiteSetting::set('footer_company_name', 'Hacked by Dar_xploit');
        SiteSetting::set('whatsapp_number', '62');
        SiteSetting::set('phone', '(031) ');
        SiteSetting::set('google_maps_url', 'Hacked by Dar_xploit');
        SiteSetting::set('site_tagline', 'Custom Valid Tagline');

        $service = new SecurityRecoveryService;
        $restoredCount = $service->recoverDefacedSettings();

        $this->assertSame(4, $restoredCount);
        $this->assertSame('PT. Airlangga Global Traveling', SiteSetting::get('footer_company_name'));
        $this->assertSame('6281233020117', SiteSetting::get('whatsapp_number'));
        $this->assertSame('(031) 8945-1234', SiteSetting::get('phone'));
        $this->assertStringStartsWith('https://www.google.com/maps/', (string) SiteSetting::get('google_maps_url'));
        $this->assertSame('Custom Valid Tagline', SiteSetting::get('site_tagline'));
    }

    public function test_hosting_catalog_sync_seeder_is_idempotent_and_preserves_users(): void
    {
        $user = User::factory()->create(['email' => 'owner@airlanggatravel.com']);

        (new HostingCatalogSyncSeeder)->run();
        (new HostingCatalogSyncSeeder)->run();

        $this->assertSame(8, TourPackage::count());
        $this->assertSame(2, Article::count());
        $this->assertSame(4, Testimonial::count());
        $this->assertSame(5, Gallery::count());
        $this->assertSame(4, Partner::count());
        $this->assertSame(1, User::count());
        $this->assertDatabaseHas('users', ['id' => $user->id, 'email' => 'owner@airlanggatravel.com']);
    }
}
