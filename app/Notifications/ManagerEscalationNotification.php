<?php

namespace App\Notifications;

use App\Models\Project;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ManagerEscalationNotification extends Notification
{
    use Queueable;

    public function __construct(
        protected Project $project,
        protected User $sender,
        protected string $message,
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
            'sender_id' => $this->sender->id,
            'sender_name' => $this->sender->name,
            'message' => $this->message,
        ];
    }
}
