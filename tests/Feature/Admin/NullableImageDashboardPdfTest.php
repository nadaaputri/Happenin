<?php

namespace Tests\Feature\Admin;

class NullableImageDashboardPdfTest extends AdminEventTestCase
{
    public function test_dashboard_menampilkan_no_image_saat_event_tanpa_gambar(): void
    {
        $this->buatEvent(null);

        $this->actingAs($this->admin)
            ->get(route('dashboard.index'))
            ->assertOk()
            ->assertSee('No Image')
            ->assertDontSee('class="w-24 h-24 object-cover"', false);
    }

    public function test_dashboard_tetap_menampilkan_gambar_saat_event_punya_gambar(): void
    {
        $this->buatEvent('poster.jpg');

        $this->actingAs($this->admin)
            ->get(route('dashboard.index'))
            ->assertOk()
            ->assertSee('img/poster.jpg', false)
            ->assertDontSee('No Image');
    }

    public function test_laporan_pdf_berhasil_dan_menampilkan_no_image_saat_event_tanpa_gambar(): void
    {
        $event = $this->buatEvent(null);

        $html = view('events.events-report', ['events' => collect([$event])])->render();
        $this->assertStringContainsString('No Image', $html);
        $this->assertStringNotContainsString('<img', $html);

        $response = $this->actingAs($this->admin)
            ->get(route('dashboard.events.download-pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->assertStringStartsWith('%PDF-', $response->getContent());
    }
}
