<?php

namespace App\Observers;

use App\Models\Task;
use App\Models\TaskComment;
use App\Notifications\TaskActivityNotification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class TaskObserver
{
    public function updated(Task $task): void
    {
        $actor = Auth::user();
        if (! $actor) {
            return;
        }

        $logs = [];
        $statusLabels = [
            'todo' => 'To Do',
            'in_progress' => 'In Progress',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
        ];

        // 1. Deteksi perubahan Status
        if ($task->wasChanged('status')) {
            $oldLabel = $statusLabels[$task->getOriginal('status')] ?? $task->getOriginal('status');
            $newLabel = $statusLabels[$task->status] ?? $task->status;

            $statusLog = "mengubah status dari {$oldLabel} menjadi {$newLabel}";

            if (in_array($task->status, ['completed', 'cancelled'], true) && filled($task->completion_note)) {
                $statusLog .= " — Catatan: \"{$task->completion_note}\"";
            }

            $logs[] = $statusLog;

            $this->notifyStakeholdersOnStatusChange($task, $actor->id, $actor->name, $newLabel);
        }

        // 2. Deteksi perubahan Prioritas
        if ($task->wasChanged('priority')) {
            $oldPriority = strtoupper((string) $task->getOriginal('priority'));
            $newPriority = strtoupper((string) $task->priority);
            $logs[] = "mengubah prioritas dari {$oldPriority} menjadi {$newPriority}";
        }

        // 3. Deteksi perubahan Deadline
        if ($task->wasChanged('due_date')) {
            $oldDate = $task->getOriginal('due_date')
                ? Carbon::parse($task->getOriginal('due_date'))->format('d M Y')
                : 'Tanpa Deadline';
            $newDate = $task->due_date
                ? $task->due_date->format('d M Y')
                : 'Tanpa Deadline';

            if ($oldDate !== $newDate) {
                $logs[] = "mengubah deadline dari {$oldDate} menjadi {$newDate}";
            }
        }

        if (! empty($logs)) {
            TaskComment::create([
                'task_id' => $task->id,
                'user_id' => $actor->id,
                'comment' => $actor->name . ' ' . implode(', serta ', $logs) . '.',
                'is_system' => true,
            ]);
        }
    }

    private function notifyStakeholdersOnStatusChange(
        Task $task,
        int $actorId,
        string $actorName,
        string $newLabel
    ): void {
        $task->loadMissing(['creator', 'assignees']);

        // Beri tahu Pembuat Task (Pengirim) jika yang mengubah status bukan dirinya sendiri
        if ($task->creator && (int) $task->creator->id !== $actorId) {
            $task->creator->notify(new TaskActivityNotification(
                task: $task,
                type: 'status_changed',
                title: 'Status Tugas Diperbarui',
                message: "{$actorName} mengubah status \"{$task->title}\" menjadi {$newLabel}.",
                actorName: $actorName,
                targetTab: 'sent',
            ));
        }

        // Beri tahu rekan Assignee lainnya (jika multi-assignee atau diubah Admin)
        foreach ($task->assignees as $assignee) {
            if ((int) $assignee->id !== $actorId && (int) $assignee->id !== (int) $task->created_by) {
                $assignee->notify(new TaskActivityNotification(
                    task: $task,
                    type: 'status_changed',
                    title: 'Status Tugas Diperbarui',
                    message: "{$actorName} mengubah status \"{$task->title}\" menjadi {$newLabel}.",
                    actorName: $actorName,
                    targetTab: 'incoming',
                ));
            }
        }
    }
}