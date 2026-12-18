<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * CR-002: laporan kehadiran boleh dimuat turun sebagai PDF.
 */
class ReportPdfTest extends TestCase
{
    use RefreshDatabase;

    private string $url = '/admin/attendance/report?intake_id=3&batch_id=3&submit=1&export=pdf';

    public function test_admin_can_download_report_as_pdf(): void
    {
        $this->seed();

        $response = $this->actingAs(User::where('username', 'admin')->first())->get($this->url);

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_guest_cannot_download_report(): void
    {
        $this->get($this->url)->assertRedirect('/login');
    }
}
