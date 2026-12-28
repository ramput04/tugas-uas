<?php

namespace Tests\Feature;

use App\Models\Club;
use App\Models\ClubEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_admin(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_editor_receives_403_on_user_management_and_admin_only_modules(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);

        $this->actingAs($editor)
            ->get(route('admin.users.index'))
            ->assertForbidden();

        $this->actingAs($editor)
            ->get(route('admin.clubs.index'))
            ->assertForbidden();

        $this->actingAs($editor)
            ->get(route('admin.pages.index'))
            ->assertForbidden();

        $this->actingAs($editor)
            ->get(route('admin.study-programs.index'))
            ->assertForbidden();

        $this->actingAs($editor)
            ->get(route('admin.facilities.index'))
            ->assertForbidden();

        $this->actingAs($editor)
            ->get(route('admin.posts.index'))
            ->assertOk();

        $this->actingAs($editor)
            ->get(route('admin.events.index'))
            ->assertOk();
    }

    public function test_admin_can_create_club_and_duplicate_names_generate_unique_slugs(): void
    {
        Storage::fake(config('filesystems.default'));

        $admin = User::factory()->create(['role' => 'admin']);

        $pngBinary = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');

        $this->actingAs($admin)
            ->post(route('admin.clubs.store'), [
                'name' => 'UKM Robotika',
                'category' => 'Akademik',
                'description' => 'Tim riset robotika kampus.',
                'advisor' => 'Dr. Budi',
                'contact' => 'robotika@kampus.test',
                'is_active' => '1',
                'logo' => UploadedFile::fake()->createWithContent('logo.png', $pngBinary),
            ])
            ->assertRedirect(route('admin.clubs.index'));

        $this->actingAs($admin)
            ->post(route('admin.clubs.store'), [
                'name' => 'UKM Robotika',
                'category' => 'Akademik',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.clubs.index'));

        $this->assertDatabaseHas('clubs', ['slug' => 'ukm-robotika']);
        $this->assertDatabaseHas('clubs', ['slug' => 'ukm-robotika-2']);
    }

    public function test_event_is_rejected_when_ends_at_is_before_starts_at(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);
        $club = Club::create([
            'name' => 'UKM Musik',
            'slug' => 'ukm-musik',
            'category' => 'Seni',
            'is_active' => true,
        ]);

        $this->actingAs($editor)
            ->post(route('admin.events.store'), [
                'club_id' => $club->id,
                'title' => 'Konser Kampus',
                'starts_at' => '2026-12-30 14:00:00',
                'ends_at' => '2026-12-30 12:00:00',
            ])
            ->assertSessionHasErrors('ends_at');

        $this->assertDatabaseCount('club_events', 0);
    }

    public function test_deleting_club_cascades_to_its_events(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $club = Club::create([
            'name' => 'UKM Teater',
            'slug' => 'ukm-teater',
            'category' => 'Seni',
            'is_active' => true,
        ]);

        ClubEvent::create([
            'club_id' => $club->id,
            'title' => 'Pentas Akhir Tahun',
            'slug' => 'pentas-akhir-tahun',
            'starts_at' => now()->addDays(5),
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.clubs.destroy', $club))
            ->assertRedirect(route('admin.clubs.index'));

        $this->assertDatabaseCount('clubs', 0);
        $this->assertDatabaseCount('club_events', 0);
    }

    public function test_login_logout_and_no_public_registration(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin-uji@kemahasiswaan.test',
            'password' => 'rahasia123',
            'role' => 'admin',
        ]);

        $this->get('/register')->assertNotFound();

        $this->post(route('login.attempt'), [
            'email' => $admin->email,
            'password' => 'rahasia123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();
    }
}
