<?php

namespace Tests\Unit;

use App\Services\AdminSiteSettingsImageManager;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminSiteSettingsImageManagerTest extends TestCase
{
    public function test_replacement_prepares_new_file_and_defers_old_file_cleanup(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('settings/old.webp', 'old image');

        $manager = new AdminSiteSettingsImageManager;
        $changes = $manager->prepare(
            ['logo_header' => 'settings/old.webp'],
            ['logo_header' => 'images/logo-header.png'],
            ['logo_header_file' => UploadedFile::fake()->image('new.png')],
            ['logo_header' => false],
        );

        Storage::disk('public')->assertExists('settings/old.webp');
        Storage::disk('public')->assertExists($changes['payload']['logo_header']);
        $this->assertSame(['settings/old.webp'], $changes['old_paths']);
        $this->assertCount(1, $changes['new_paths']);

        $manager->deleteFiles($changes['old_paths']);
        Storage::disk('public')->assertMissing('settings/old.webp');
    }

    public function test_reset_prepares_default_without_deleting_old_file_immediately(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('settings/old.webp', 'old image');

        $changes = (new AdminSiteSettingsImageManager)->prepare(
            ['logo_header' => 'settings/old.webp'],
            ['logo_header' => 'images/logo-header.png'],
            [],
            ['logo_header' => true],
        );

        $this->assertSame('images/logo-header.png', $changes['payload']['logo_header']);
        $this->assertSame(['settings/old.webp'], $changes['old_paths']);
        Storage::disk('public')->assertExists('settings/old.webp');
    }
}
