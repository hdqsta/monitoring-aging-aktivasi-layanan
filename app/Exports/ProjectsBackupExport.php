<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ProjectsBackupExport implements FromCollection, WithHeadings, WithMapping
{
    protected $projects;

    public function __construct($projects)
    {
        // Eager load relations to prevent N+1 issues during export mapping
        if ($projects instanceof \Illuminate\Database\Eloquent\Collection) {
            $this->projects = $projects->loadMissing(['ptl', 'region', 'noteWeeklies']);
        } else {
            $this->projects = $projects;
        }
    }

    public function collection()
    {
        return $this->projects;
    }

    public function headings(): array
    {
        return [
            'idpa',
            'namaproduk',
            'alamat',
            'customername',
            'createddate',
            'createdon',
            'jenismutasi',
            'targetaktivasi',
            'statuspa',
            'namaptl',
            'picsubbidang',
            'disposisi_ptl',
            'konfirmasi_ptl',
            'kendala_pa',
            'aging',
            'target_rfs',
            'note_weekly_kendala',
            'note_weekly_progress',
            'statusinstalasikorporat',
            'kendalaglobal',
            'tanggalprovisioning',
        ];
    }

    public function map($project): array
    {
        // Get the latest weekly note if it exists
        $latestNote = $project->noteWeeklies->first(); // Since they are ordered by desc/created_at usually, or we can sort them manually
        if ($latestNote === null && $project->noteWeeklies()->exists()) {
            $latestNote = $project->noteWeeklies()->latest()->first();
        }
        
        $noteWeeklyKendala = $latestNote ? $latestNote->kendala : null;
        $noteWeeklyProgress = $latestNote ? $latestNote->progress : null;

        return [
            $project->project_number,
            $project->product_name,
            $project->address,
            $project->customer_name,
            $project->created_date ? $project->created_date->format('Y-m-d') : null,
            $project->created_on ? $project->created_on->format('Y-m-d H:i:s') : null,
            $project->mutation_type,
            $project->target_activation ? $project->target_activation->format('Y-m-d') : null,
            $project->pa_status,
            $project->ptl_name,
            $project->pic_sub_bidang,
            $project->ptl_disposition,
            $project->ptl_confirmation,
            $project->pa_constraint,
            $project->aging_days,
            $project->target_rfs ? $project->target_rfs->format('Y-m-d') : null,
            $noteWeeklyKendala,
            $noteWeeklyProgress,
            $project->installation_status,
            $project->pa_constraint, // kendalaglobal fallback
            $project->completion_date ? $project->completion_date->format('Y-m-d') : null,
        ];
    }
}
