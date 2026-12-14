<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TaskActivityNotification extends Notification
{
    use Queueable;

    public function __construct(
        private Task $task,
        private string $type, // 'assigned', 'status_changed', 'commented'
        private string $title,
        private string $message,
        private string $actorName,
        private string $targetTab = 'incoming',
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'task_id' => $this->task->id,
            'task_title' => $this->task->title,
            'type' => $this->type,
            'title' => $this->title,
            'message' => $this->message,
            'actor_name' => $this->actorName,
            'url' => route('tasks.index', [
                'tab' => $notifiable->isAdmin() ? 'all' : $this->targetTab,
                'search' => $this->task->title,
            ]),
        ];
    }
}