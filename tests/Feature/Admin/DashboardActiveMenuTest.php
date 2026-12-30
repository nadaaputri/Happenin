<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardActiveMenuTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function kelasMenu(string $html, string $href): string
    {
        $dom = new DOMDocument();
        $dom->loadHTML($html, LIBXML_NOERROR);
        $xpath = new DOMXPath($dom);

        $node = $xpath->query(sprintf('//nav//a[@href="%s"]', $href))->item(0);
        $this->assertNotNull($node);

        return $node->attributes->getNamedItem('class')?->nodeValue ?? '';
    }

    public function test_menu_dashboard_aktif_saat_membuka_halaman_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $html = $this->actingAs($admin)
            ->get(route('dashboard.index'))
            ->assertOk()
            ->getContent();

        $kelasDashboard = $this->kelasMenu($html, route('dashboard.index'));
        $kelasKelolaUser = $this->kelasMenu($html, route('dashboard.users.index'));

        $this->assertStringContainsString('bg-indigo-800 text-white', $kelasDashboard);
        $this->assertStringNotContainsString('text-indigo-200', $kelasDashboard);

        $this->assertStringContainsString('text-indigo-200', $kelasKelolaUser);
        $this->assertStringNotContainsString('bg-indigo-800', $kelasKelolaUser);
    }

    public function test_menu_kelola_user_aktif_saat_membuka_halaman_kelola_user(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $html = $this->actingAs($admin)
            ->get(route('dashboard.users.index'))
            ->assertOk()
            ->getContent();

        $kelasKelolaUser = $this->kelasMenu($html, route('dashboard.users.index'));
        $kelasDashboard = $this->kelasMenu($html, route('dashboard.index'));

        $this->assertStringContainsString('bg-indigo-800 text-white', $kelasKelolaUser);
        $this->assertStringNotContainsString('text-indigo-200', $kelasKelolaUser);

        $this->assertStringContainsString('text-indigo-200', $kelasDashboard);
        $this->assertStringNotContainsString('bg-indigo-800', $kelasDashboard);
    }
}
