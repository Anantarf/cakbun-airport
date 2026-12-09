<?php

namespace Tests\Feature;

use App\Models\FlightSchedule;
use App\Models\Page;
use App\Models\Post;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPanelSmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    protected function makeAdmin(bool $active = true): User
    {
        $user = User::create([
            'name' => 'Admin Cakbun',
            'username' => 'admincakbun',
            'email' => 'admin@bandara-cakrabhuwana.com',
            'password' => Hash::make('secret123'),
            'is_active' => $active,
        ]);
        $user->assignRole('super_admin');

        return $user;
    }

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));

        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('Bandara Cakrabhuwana');
    }

    public function test_inactive_or_non_role_user_cannot_access_admin(): void
    {
        $inactive = $this->makeAdmin(false);
        $this->actingAs($inactive)
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $noRole = User::create([
            'name' => 'Plain User',
            'username' => 'plain',
            'email' => 'plain@bandara-cakrabhuwana.com',
            'password' => Hash::make('secret123'),
            'is_active' => true,
        ]);
        $this->actingAs($noRole)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_can_login_with_username_and_view_dashboard(): void
    {
        $admin = $this->makeAdmin();

        $this->post(route('admin.login.store'), [
            'login' => $admin->username,
            'password' => 'secret123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Aksi Cepat');
    }

    public function test_admin_can_crud_post_with_auto_webp_upload(): void
    {
        Storage::fake('public');
        $admin = $this->makeAdmin();

        $image = UploadedFile::fake()->image('banner.png', 1200, 800);

        $this->actingAs($admin)
            ->post(route('admin.posts.store'), [
                'title' => 'Latihan Terbang Malam CBN',
                'slug' => 'latihan-terbang-malam-cbn',
                'status' => 'published',
                'excerpt' => 'Ringkasan kegiatan.',
                'content' => '<p>Konten berita resmi.</p>',
                'featured_image_file' => $image,
            ])
            ->assertRedirect(route('admin.posts.index'));

        $post = Post::where('slug', 'latihan-terbang-malam-cbn')->firstOrFail();
        $this->assertNotNull($post->featured_image);
        $this->assertStringEndsWith('.webp', $post->featured_image);
        Storage::disk('public')->assertExists($post->featured_image);

        $this->actingAs($admin)
            ->put(route('admin.posts.update', $post), [
                'title' => 'Latihan Terbang Malam CBN Diperbarui',
                'slug' => 'latihan-terbang-malam-cbn',
                'status' => 'published',
                'content' => '<p>Diperbarui.</p>',
            ])
            ->assertRedirect(route('admin.posts.index'));

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'title' => 'Latihan Terbang Malam CBN Diperbarui',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.posts.destroy', $post))
            ->assertRedirect(route('admin.posts.index'));

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }

    public function test_admin_can_crud_page_and_flight_schedule(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->post(route('admin.pages.store'), [
                'title' => 'Informasi Charter CBN',
                'slug' => 'informasi-charter-cbn',
                'status' => 'published',
                'content' => '<p>Panduan layanan charter.</p>',
            ])
            ->assertRedirect(route('admin.pages.index'));

        $page = Page::where('slug', 'informasi-charter-cbn')->firstOrFail();

        $this->get(route('pages.show', $page->slug))
            ->assertOk()
            ->assertSee('Informasi Charter CBN');

        $this->actingAs($admin)
            ->post(route('admin.flights.store'), [
                'type' => 'keberangkatan',
                'airline' => 'Angkasa Aviation Academy',
                'flight_number' => 'PK-AAA',
                'route_to' => 'Latihan Area Cirebon',
                'departure_time' => '08:30',
                'days' => ['Senin', 'Rabu'],
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.flights.index'));

        $this->assertDatabaseHas('flight_schedules', [
            'airline' => 'Angkasa Aviation Academy',
            'flight_number' => 'PK-AAA',
            'route_from' => FlightSchedule::AIRPORT_ROUTE,
        ]);
    }

    public function test_admin_can_crud_tahap_2_modules(): void
    {
        Storage::fake('public');
        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->post(route('admin.facilities.store'), [
                'category' => 'Layanan Terminal',
                'name' => 'Ruang Tunggu Utama',
                'details_text' => "Kapasitas 150 orang\nPendingin udara",
                'order' => 1,
                'image_file' => UploadedFile::fake()->image('facility.jpg', 800, 600),
            ])
            ->assertRedirect(route('admin.facilities.index'));

        $this->assertDatabaseHas('facilities', ['name' => 'Ruang Tunggu Utama']);

        $this->actingAs($admin)
            ->post(route('admin.airlines.store'), [
                'name' => 'Susi Air',
                'slug' => 'susi-air',
                'routes' => 'Charter',
                'is_active' => '1',
                'logo_file' => UploadedFile::fake()->image('susi.png', 300, 120),
            ])
            ->assertRedirect(route('admin.airlines.index'));

        $this->assertDatabaseHas('airlines', ['slug' => 'susi-air']);

        $this->actingAs($admin)
            ->post(route('admin.announcements.store'), [
                'title' => 'Latihan Terbang Terjadwal',
                'message' => 'Operasional latihan terbang berlangsung pukul 08.00-15.00 WIB.',
                'type' => 'info',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.announcements.index'));

        $this->assertDatabaseHas('announcements', ['title' => 'Latihan Terbang Terjadwal']);

        $this->actingAs($admin)
            ->post(route('admin.awards.store'), [
                'title' => 'Penghargaan Keselamatan Penerbangan',
                'issuer' => 'Kementerian Perhubungan',
                'year' => 2026,
                'is_active' => '1',
                'image_file' => UploadedFile::fake()->image('award.png', 800, 600),
            ])
            ->assertRedirect(route('admin.awards.index'));

        $this->assertDatabaseHas('awards', ['title' => 'Penghargaan Keselamatan Penerbangan']);

        $this->actingAs($admin)
            ->post(route('admin.stats.store'), [
                'period_name' => 'November 2026',
                'period_date' => '2026-11-01',
                'passenger_count' => 120,
                'flight_count' => 85,
                'cargo_count' => 0,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.stats.index'));

        $this->assertDatabaseHas('airport_stats', ['period_name' => 'November 2026', 'flight_count' => 85]);
    }

    public function test_admin_can_crud_tahap_3_modules(): void
    {
        Storage::fake('public');
        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->post(route('admin.ppid.store'), [
                'title' => 'Daftar Informasi Publik 2026',
                'category' => 'informasi-berkala',
                'external_url' => 'https://hubud.kemenhub.go.id/upbu/cakrabhuwana/ppid/kontak',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.ppid.index'));

        $this->assertDatabaseHas('ppid_documents', ['title' => 'Daftar Informasi Publik 2026']);

        $msg = \App\Models\ContactMessage::create([
            'name' => 'Budi',
            'email' => 'budi@example.com',
            'subject' => 'Tanya Jadwal',
            'message' => 'Apakah ada penerbangan hari ini?',
            'status' => 'new',
            'submitted_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.messages.show', $msg))
            ->assertOk()
            ->assertSee('Tanya Jadwal');
        $this->assertDatabaseHas('contact_messages', ['id' => $msg->id, 'status' => 'read']);

        $this->actingAs($admin)
            ->post(route('admin.surveys.store'), [
                'title' => 'Laporan SKM Semester 2 2026',
                'period_date' => '2026-12-01',
                'external_url' => 'https://example.com/skm.pdf',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.surveys.index'));

        $this->assertDatabaseHas('survey_reports', ['title' => 'Laporan SKM Semester 2 2026']);

        $this->actingAs($admin)
            ->post(route('admin.media.store'), [
                'file' => UploadedFile::fake()->image('galeri.png', 800, 600),
                'alt_text' => 'Foto Terminal',
            ])
            ->assertRedirect(route('admin.media.index'));

        $media = \App\Models\Media::firstOrFail();
        $this->assertStringEndsWith('.webp', $media->path);
        Storage::disk('public')->assertExists($media->path);

        $this->actingAs($admin)
            ->post(route('admin.redirects.store'), [
                'old_path' => 'lama',
                'new_path' => '/baru',
                'status_code' => 301,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.redirects.index'));

        $this->assertDatabaseHas('redirects', ['old_path' => '/lama', 'new_path' => '/baru']);

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Operator CBN',
                'username' => 'operatorcbn',
                'email' => 'operator@bandara-cakrabhuwana.com',
                'password' => 'password123',
                'role' => 'admin',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.users.index'));

        $operator = User::where('username', 'operatorcbn')->firstOrFail();
        $this->actingAs($operator)
            ->get(route('admin.users.index'))
            ->assertForbidden();
    }

    public function test_admin_can_update_site_settings_and_reflects_on_public_pages(): void
    {
        Storage::fake('public');
        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->get(route('admin.settings.edit'))
            ->assertOk()
            ->assertSee('Identitas & Visual', false);

        $this->actingAs($admin)
            ->put(route('admin.settings.update'), [
                'airport_name' => 'Bandara Cakrabhuwana',
                'airport_official_name' => 'Bandar Udara Cakrabhuwana',
                'unit_name' => 'Kantor UPBU Kelas III Cakrabhuwana Cirebon',
                'iata_code' => 'CBN',
                'icao_code' => 'WICD',
                'welcome_name' => 'Kepala Bandara Baru Test',
                'welcome_title' => 'Kepala Kantor UPBU Kelas III Cakrabhuwana Cirebon',
                'welcome_text' => "Paragraf satu uji.\n\nParagraf dua uji.",
                'address' => 'Jl. Jenderal Sudirman No. 99, Cirebon',
                'address_short' => 'Jl. Jenderal Sudirman No. 99',
                'address_district' => 'Kec. Harjamukti, Kota Cirebon',
                'address_region' => 'Jawa Barat 45144',
                'phone_primary' => '(0231) 999888',
                'phone_secondary' => '',
                'email' => 'info@bandara-cakrabhuwana.com',
                'whatsapp' => '6281234567890',
                'operating_hours' => 'Senin–Sabtu, 07.00–17.00 WIB',
                'operating_notes' => 'Catatan operasional uji',
                'instagram_url' => 'https://www.instagram.com/bandara_cakrabhuwanacirebon',
                'welcome_photo_file' => UploadedFile::fake()->image('kepala.jpg', 600, 750),
            ])
            ->assertRedirect(route('admin.settings.edit'));

        $this->assertDatabaseHas('site_settings', [
            'key' => 'welcome_name',
            'value' => 'Kepala Bandara Baru Test',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Kepala Bandara Baru Test')
            ->assertSee('(0231) 999888');

        $this->get(route('contact.index'))
            ->assertOk()
            ->assertSee('Jl. Jenderal Sudirman No. 99, Cirebon')
            ->assertSee('info@bandara-cakrabhuwana.com')
            ->assertSee('Senin–Sabtu, 07.00–17.00 WIB');
    }
}
