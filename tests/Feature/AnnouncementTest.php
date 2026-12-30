<?php

namespace Tests\Feature;

use App\Livewire\Admin\Announcements;
use App\Models\Announcement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AnnouncementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_save_and_disable_the_storefront_announcement(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        Livewire::actingAs($admin)->test(Announcements::class)
            ->set('message', 'Fresh abayas have arrived')
            ->set('duration', 30)->call('save')->assertHasNoErrors();
        $this->get('/')->assertOk()->assertSee('Fresh abayas have arrived');
        Livewire::actingAs($admin)->test(Announcements::class)
            ->set('enabled', false)->call('save')->assertHasNoErrors();
        $this->get('/')->assertOk()->assertDontSee('Fresh abayas have arrived');
        $this->assertFalse(Announcement::find(1)->enabled);
    }

    public function test_only_admins_can_access_settings(): void
    {
        $this->get('/admin/announcements')->assertRedirect('/login');
        $this->actingAs(User::factory()->create(['is_admin' => false]))
            ->get('/admin/announcements')->assertForbidden();
    }

    public function test_invalid_settings_are_rejected(): void
    {
        Livewire::actingAs(User::factory()->create(['is_admin' => true]))
            ->test(Announcements::class)->set('message', '   ')->set('duration', 0)
            ->call('save')->assertHasErrors(['message', 'duration']);
    }
}
