<?php

namespace Tests\Feature;

use App\Http\Controllers\PageController;
use App\Models\ContactMessage;
use App\Models\Page;
use App\Models\PpidDocument;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\PageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PpidSeederIntegrityTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_does_not_delete_contact_messages(): void
    {
        $message = ContactMessage::create([
            'name' => 'Penumpang Uji',
            'email' => 'penumpang@example.com',
            'subject' => 'Pertanyaan Layanan',
            'message' => 'Apakah layanan PPID aktif?',
            'status' => 'new',
            'submitted_at' => now(),
        ]);

        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('contact_messages', ['id' => $message->id]);
    }

    public function test_seeder_preserves_admin_cms_edits_on_pages(): void
    {
        $this->seed(PageSeeder::class);

        $page = Page::where('slug', 'profil-bandara-cakrabhuwana')->firstOrFail();
        $page->update([
            'title' => 'Profil Bandara Diedit Admin',
            'content' => '<p>Konten kustom admin.</p>',
        ]);

        $this->seed(PageSeeder::class);

        $page->refresh();
        $this->assertSame('Profil Bandara Diedit Admin', $page->title);
        $this->assertSame('<p>Konten kustom admin.</p>', $page->content);
    }

    public function test_all_ppid_routes_from_seeder_load_successfully(): void
    {
        $this->seed(PageSeeder::class);

        $this->get('/ppid')->assertOk();

        foreach (array_keys(PageController::PPID_MAP) as $sub) {
            if (in_array($sub, ['visi-misi', 'tugas-dan-fungsi'], true)) {
                $this->get('/ppid/'.$sub)->assertStatus(301);

                continue;
            }

            $this->get('/ppid/'.$sub)->assertOk();
        }
    }

    public function test_ppid_document_with_external_url_renders_properly(): void
    {
        $this->seed(PageSeeder::class);

        PpidDocument::create([
            'title' => 'Dokumen Regulasi Uji CBN',
            'category' => 'regulasi',
            'external_url' => 'https://hubud.kemenhub.go.id/upbu/cakrabhuwana/ppid/kontak',
            'is_active' => true,
            'published_at' => now(),
            'sort_order' => 1,
        ]);

        $this->get('/ppid/regulasi')
            ->assertOk()
            ->assertSee('Dokumen Regulasi Uji CBN')
            ->assertSee('https://hubud.kemenhub.go.id/upbu/cakrabhuwana/ppid/kontak', false);
    }
}
