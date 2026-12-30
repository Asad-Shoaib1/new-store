<?php

namespace Tests\Feature;

use App\Models\HeroSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HeroSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_change_video_and_height_and_disable_playback(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->get('/admin/homepage-video')->assertOk();
        $this->put('/admin/homepage-video', ['video_url' => 'https://example.com/bags.mp4', 'height' => 75, 'enabled' => 1])
            ->assertSessionHasNoErrors()->assertRedirect('/admin/homepage-video');
        $this->get('/')->assertOk()->assertSee('https://example.com/bags.mp4')->assertSee('--hero-height: 75svh', false);
        $this->put('/admin/homepage-video', ['video_url' => 'https://example.com/bags.mp4', 'height' => 50, 'enabled' => 0])->assertSessionHasNoErrors();
        $this->get('/')->assertDontSee('x-ref="video"', false);
    }

    public function test_upload_is_stored_and_used_on_storefront(): void
    {
        Storage::fake('media');
        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->put('/admin/homepage-video', [
                'video' => UploadedFile::fake()->create('bags.mp4', 100, 'video/mp4'),
                'height' => 50, 'enabled' => 1,
            ])->assertSessionHasNoErrors();
        $url = HeroSetting::find(1)->video_url;
        Storage::disk('media')->assertExists(substr($url, strlen('/media/')));
        $this->get('/')->assertSee($url);
    }

    public function test_invalid_urls_files_and_heights_are_rejected(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->put('/admin/homepage-video', [
                'video_url' => 'javascript:alert(1)', 'poster_url' => '//untrusted.test/photo.jpg',
                'video' => UploadedFile::fake()->create('bad.php', 1, 'text/plain'), 'height' => 500,
            ])->assertSessionHasErrors(['video_url', 'poster_url', 'video', 'height']);
    }

    public function test_guests_and_non_admins_cannot_modify_video(): void
    {
        $this->get('/admin/homepage-video')->assertRedirect('/login');
        $this->put('/admin/homepage-video', [])->assertRedirect('/login');
        $this->actingAs(User::factory()->create(['is_admin' => false]));
        $this->get('/admin/homepage-video')->assertForbidden();
        $this->put('/admin/homepage-video', [])->assertForbidden();
    }
}
