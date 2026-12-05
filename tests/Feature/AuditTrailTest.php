<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Project;
use App\Models\Region;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AuditTrailTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    private function makeProject(Region $region, string $number = '123456'): Project
    {
        return Project::create([
            'project_number' => $number,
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
    }

    public function test_project_creation_log_is_linked_to_the_project(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $this->actingAs($admin);
        $region = Region::create(['name' => 'PALEMBANG', 'code' => 'PLG']);

        $project = $this->makeProject($region);

        $log = ActivityLog::where('description', 'like', 'Membuat proyek:%')->first();
        $this->assertNotNull($log);
        $this->assertSame($project->id, (int) $log->subject_id);
        $this->assertSame(Project::class, $log->subject_type);
    }

    public function test_region_cleanup_without_backup_is_logged(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $region = Region::create(['name' => 'PALEMBANG', 'code' => 'PLG']);
        $p1 = $this->makeProject($region, '111111');
        $p2 = $this->makeProject($region, '222222');

        $this->actingAs($admin)->put(
            route('project-cleanup.update', base64_encode('PALEMBANG')),
            ['project_ids' => [$p1->id, $p2->id], 'backup' => '0']
        )->assertRedirect();

        $this->assertDatabaseCount('projects', 0);
        $log = ActivityLog::where('description', 'like', 'Cleanup wilayah PALEMBANG%')->first();
        $this->assertNotNull($log, 'Cleanup tanpa backup harus tercatat');
        $this->assertStringContainsString('hapus 2 proyek', $log->description);
        $this->assertStringContainsString('tanpa backup', $log->description);
        $this->assertSame($admin->id, (int) $log->causer_id);
    }

    public function test_user_changes_are_logged_without_exposing_password(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $this->actingAs($admin);

        $user = User::factory()->create(['role' => 'Officer', 'name' => 'Budi']);
        $this->assertDatabaseHas('activity_logs', ['log_name' => 'users', 'subject_id' => $user->id]);

        $user->update(['role' => 'Manager', 'password' => bcrypt('rahasia-baru-123')]);
        $log = ActivityLog::where('description', 'like', 'Update pengguna: Budi%')->latest('id')->first();
        $this->assertNotNull($log);
        $this->assertStringContainsString('role: Officer → Manager', $log->description);
        $this->assertStringContainsString('password diubah', $log->description);
        $this->assertStringNotContainsString('$2y$', $log->description);
        $this->assertStringNotContainsString('$2y$', json_encode($log->properties));

        $user->delete();
        $this->assertDatabaseHas('activity_logs', ['log_name' => 'users', 'description' => 'Hapus pengguna: Budi (' . $user->email . ', Manager)']);
    }
}
