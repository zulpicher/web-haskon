<?php

namespace App\Notifications;

use App\Models\SystemSetting;
use App\Models\Task;
use App\Notifications\Channels\WhatsAppChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TaskActivityNotification extends Notification
{
    use Queueable;

    public function __construct(
        private Task $task,
        private string $type, // 'assigned' | 'status_changed' | 'commented'
        private string $title,
        private string $message,
        private string $actorName,
        private string $targetTab = 'incoming',
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', WhatsAppChannel::class];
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
            'url' => $this->targetUrl($notifiable),
        ];
    }

    public function toWhatsapp(object $notifiable): ?array
    {
        $settingMap = [
            'assigned' => ['key' => 'wa_notify_task_assigned', 'default' => true],
            'status_changed' => ['key' => 'wa_notify_task_status', 'default' => true],
            'commented' => ['key' => 'wa_notify_task_comment', 'default' => false],
        ];

        if (isset($settingMap[$this->type])) {
            $cfg = $settingMap[$this->type];
            if (! SystemSetting::getBool($cfg['key'], $cfg['default'])) {
                return null;
            }
        }

        $this->task->loadMissing('group');

        $recipientName = $notifiable->name ?? 'Team Member';
        $groupName = $this->task->group?->name ?? '-';
        $priority = strtoupper((string) $this->task->priority);
        $dueDate = $this->task->due_date ? $this->task->due_date->format('d M Y') : 'No due date';
        $statusLabel = match ($this->task->status) {
            'todo' => 'To Do',
            'in_progress' => 'In Progress',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            default => ucfirst((string) $this->task->status),
        };

        $lines = [
            "*HASKON — {$this->title}*",
            '',
            "Hello {$recipientName},",
            $this->message,
            '',
            "• *Task:* {$this->task->title}",
            "• *Group:* {$groupName}",
            "• *Priority:* {$priority}",
            "• *Status:* {$statusLabel}",
            "• *Due Date:* {$dueDate}",
        ];

        if (
            $this->type === 'status_changed'
            && in_array($this->task->status, ['completed', 'cancelled'], true)
            && filled($this->task->completion_note)
        ) {
            $lines[] = "• *Note:* {$this->task->completion_note}";
        }

        $lines[] = '';
        $lines[] = 'Open portal: ' . $this->targetUrl($notifiable);

        return [
            'module' => 'Task Management',
            'message' => implode("\n", $lines),
        ];
    }

    private function targetUrl(object $notifiable): string
    {
        $isAdmin = method_exists($notifiable, 'isAdmin') && $notifiable->isAdmin();

        return route('tasks.index', [
            'tab' => $isAdmin ? 'all' : $this->targetTab,
            'task_id' => $this->task->id,
            'open' => $this->type === 'commented' ? 'comments' : 'detail',
        ]);
    }
}
