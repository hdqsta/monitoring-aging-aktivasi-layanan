<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Region;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProjectBackupTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    public function test_admin_can_delete_all_projects_with_backup(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $region = Region::create(['name' => 'PALEMBANG', 'code' => 'PLG']);
        
        Project::create([
            'project_number' => '123456',
            'customer_name' => 'Test Customer',
            'product_name' => 'Internet',
            'address' => 'Palembang',
            'region_id' => $region->id,
            'status' => 'On Progress',
            'pa_status' => 'AKTIVASI',
            'installation_status' => 'OPEN',
            'created_on' => now(),
            'target_date' => now(),
        ]);

        $response = $this->actingAs($admin)
            ->delete(route('projects.delete-all'), ['backup' => '1']);

        $response->assertRedirect();
        $response->assertSessionHas('download_backup');
        
        $filename = session('download_backup');
        $this->assertNotNull($filename);
        $this->assertStringContainsString('backup_projects_delete_all_', $filename);

        Storage::disk('local')->assertExists('backups/' . $filename);
        $this->assertDatabaseCount('projects', 0);
    }

    public function test_admin_can_delete_all_projects_without_backup(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $region = Region::create(['name' => 'PALEMBANG', 'code' => 'PLG']);
        
        Project::create([
            'project_number' => '123456',
            'customer_name' => 'Test Customer',
            'product_name' => 'Internet',
            'address' => 'Palembang',
            'region_id' => $region->id,
            'status' => 'On Progress',
            'pa_status' => 'AKTIVASI',
            'installation_status' => 'OPEN',
            'created_on' => now(),
            'target_date' => now(),
        ]);

        $response = $this->actingAs($admin)
            ->delete(route('projects.delete-all'), ['backup' => '0']);

        $response->assertRedirect();
        $response->assertSessionMissing('download_backup');
        $this->assertDatabaseCount('projects', 0);
    }
}
