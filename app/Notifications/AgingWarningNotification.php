<?php

namespace App\Notifications;

use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AgingWarningNotification extends Notification
{
    use Queueable;

    public function __construct(
        protected Project $project,
        protected string $level,
        protected int $agingDays,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'project_id' => $this->project->id,
            'project_number' => $this->project->project_number,
            'customer_name' => $this->project->customer_name,
            'level' => $this->level,
            'aging_days' => $this->agingDays,
            'pic_sub_bidang' => $this->project->pic_sub_bidang,
            'message' => "Proyek {$this->project->project_number} ({$this->project->customer_name}) telah memasuki level {$this->level} ({$this->agingDays} hari)",
        ];
    }
}
