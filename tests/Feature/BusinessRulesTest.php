<?php

namespace Tests\Feature;

use App\Imports\ProjectsImport;
use App\Models\Project;
use App\Models\Region;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Core rules behind the Triple-Layer Audit Trap:
 * aging categories, the workflow lock, import status validation and PTL data scoping.
 */
class BusinessRulesTest extends TestCase
{
    use RefreshDatabase;

    private Region $region;

    protected function setUp(): void
    {
        parent::setUp();
        $this->region = Region::create(['name' => 'Sumatera Selatan', 'code' => 'SS']);
    }

    private function makeProject(array $attrs = []): Project
    {
        return Project::create(array_merge([
            'project_number' => (string) random_int(100000, 999999),
            'customer_name' => 'Test Customer',
            'product_name' => 'Internet',
            'address' => 'Palembang',
            'region_id' => $this->region->id,
            'status' => 'On Progress',
            'pa_status' => 'AKTIVASI',
            'installation_status' => 'OPEN',
            'created_on' => now(),
            'target_date' => now(),
        ], $attrs));
    }

    // --- Layer 1: aging categories (default thresholds 30 / 90 / 180 days) ---

    public function test_aging_level_follows_day_thresholds(): void
    {
        $cases = [0 => 'On Track', 30 => 'On Track', 31 => 'Warning', 90 => 'Warning',
                  91 => 'Critical', 180 => 'Critical', 181 => 'Overdue'];

        foreach ($cases as $days => $expected) {
            $project = $this->makeProject(['created_on' => now('Asia/Jakarta')->subDays($days)]);
            $this->assertSame($expected, $project->aging_level, "{$days} days");
        }
    }

    public function test_finished_project_stops_aging(): void
    {
        $project = $this->makeProject(['created_on' => now()->subDays(400), 'status' => 'Selesai']);

        $this->assertSame(0, $project->aging_days);
        $this->assertSame('On Track', $project->aging_level);
    }

    public function test_sql_aging_scope_matches_php_accessor(): void
    {
        $project = $this->makeProject(['created_on' => now('Asia/Jakarta')->subDays(45)]);

        $this->assertEquals(45, Project::withAging()->find($project->id)->getAttributes()['aging_days']);
    }

    // --- Layer 2: workflow lock on weekly progress ---

    public function test_progress_update_is_locked_without_pa_constraint(): void
    {
        $ptl = User::factory()->create(['role' => 'PTL']);
        $project = $this->makeProject(['ptl_id' => $ptl->id]);

        $this->actingAs($ptl)
            ->put(route('projects.progress.update', $project), ['status' => 'On Progress'])
            ->assertSessionHasErrors('pa_constraint');
    }

    public function test_progress_update_saves_with_pa_constraint_and_records_editor(): void
    {
        $ptl = User::factory()->create(['role' => 'PTL']);
        $project = $this->makeProject(['ptl_id' => $ptl->id]);

        $this->actingAs($ptl)
            ->put(route('projects.progress.update', $project), ['pa_constraint' => 'Tidak Ada Kendala'])
            ->assertSessionHasNoErrors();

        $project->refresh();
        $this->assertSame('Tidak Ada Kendala', $project->pa_constraint);
        $this->assertSame($ptl->id, $project->updated_by);
    }

    // --- Data scoping: PTL only touches assigned projects, Manager is read-only ---

    public function test_ptl_cannot_open_or_update_another_ptls_project(): void
    {
        $owner = User::factory()->create(['role' => 'PTL']);
        $other = User::factory()->create(['role' => 'PTL']);
        $project = $this->makeProject(['ptl_id' => $owner->id]);

        $this->actingAs($other)->get(route('projects.progress.form', $project))->assertForbidden();
        $this->actingAs($other)
            ->put(route('projects.progress.update', $project), ['pa_constraint' => 'x'])
            ->assertForbidden();
    }

    public function test_manager_cannot_update_progress(): void
    {
        $manager = User::factory()->create(['role' => 'Manager']);
        $project = $this->makeProject();

        $this->actingAs($manager)
            ->put(route('projects.progress.update', $project), ['pa_constraint' => 'x'])
            ->assertForbidden();
    }

    public function test_only_admin_and_officer_can_import(): void
    {
        foreach (['PTL', 'Manager'] as $role) {
            $this->actingAs(User::factory()->create(['role' => $role]))
                ->get(route('import.index'))->assertForbidden();
        }
        $this->actingAs(User::factory()->create(['role' => 'Officer']))
            ->get(route('import.index'))->assertOk();
    }

    // --- Import: PA status x installation status combinations ---

    private function importRow(string $paStatus, string $installStatus): array
    {
        $import = new ProjectsImport('update');
        $import->model([
            'idpa' => (string) random_int(100000, 999999),
            'picsubbidang' => 'Sumatera Selatan',
            'customername' => 'Test Customer',
            'createddate' => now()->format('Y-m-d'),
            'createdon' => now()->format('Y-m-d H:i:s'),
            'statuspa' => $paStatus,
            'statusinstalasikorporat' => $installStatus,
        ]);

        return $import->getErrors();
    }

    public function test_import_accepts_valid_status_combinations(): void
    {
        foreach ([['AKTIVASI', 'OPEN'], ['AKTIVASI', 'ON PROGRESS'], ['AKTIVASI', 'BAI'],
                  ['READY TO BILL', 'BAI'], ['READY TO BILL', 'DONE'], ['PA CANCEL', 'CANCEL']] as [$pa, $inst]) {
            $errors = implode(' ', $this->importRow($pa, $inst));
            $this->assertStringNotContainsString('kombinasi status tidak valid', $errors, "{$pa} + {$inst}");
        }
    }

    public function test_import_rejects_invalid_status_combinations(): void
    {
        foreach ([['READY TO BILL', 'ON PROGRESS'], ['READY TO BILL', 'OPEN'], ['PA CANCEL', 'DONE'],
                  ['AKTIVASI', 'DONE'], ['AKTIVASI', 'CANCEL']] as [$pa, $inst]) {
            $errors = implode(' ', $this->importRow($pa, $inst));
            $this->assertStringContainsString('kombinasi status tidak valid', $errors, "{$pa} + {$inst}");
        }
    }
}
