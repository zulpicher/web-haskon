<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\TaskComment;
use App\Notifications\TaskActivityNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TaskCommentController extends Controller
{
    public function store(Request $request, Task $task)
    {
        $actor = $request->user();

        abort_unless(
            $task->canBeAccessedBy($actor),
            403,
            'You do not have permission to comment on this task.'
        );

        $validated = $request->validate([
            'comment' => [
                'required',
                'string',
                'max:5000',
            ],
            'attachment' => [
                'nullable',
                'file',
                'max:10240',
                'mimes:jpg,jpeg,png,webp,pdf,doc,docx,xls,xlsx,txt,zip',
            ],
        ], [
            'comment.required' => 'Please enter a comment.',
            'comment.max' => 'Comment may not exceed 5000 characters.',
            'attachment.file' => 'Attachment must be a valid file.',
            'attachment.max' => 'Attachment size may not exceed 10 MB.',
            'attachment.mimes' => 'Unsupported file format (allowed: jpg, png, webp, pdf, doc, xls, txt, zip).',
        ]);

        $attachmentPath = null;
        $attachmentName = null;
        $attachmentMime = null;
        $attachmentSize = null;

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');

            $attachmentPath = $file->store('task-comments', 'local');
            $attachmentName = $file->getClientOriginalName();
            $attachmentMime = $file->getMimeType();
            $attachmentSize = $file->getSize();
        }

        TaskComment::create([
            'task_id' => $task->id,
            'user_id' => $actor->id,
            'comment' => $validated['comment'],
            'is_system' => false,
            'attachment_path' => $attachmentPath,
            'attachment_name' => $attachmentName,
            'attachment_mime' => $attachmentMime,
            'attachment_size' => $attachmentSize,
        ]);

        $task->loadMissing(['creator', 'assignees']);

        if ($task->creator && (int) $task->creator->id !== (int) $actor->id) {
            $task->creator->notify(new TaskActivityNotification(
                task: $task,
                type: 'commented',
                title: 'New Task Comment',
                message: "{$actor->name} commented on \"{$task->title}\".",
                actorName: $actor->name,
                targetTab: 'sent',
            ));
        }

        foreach ($task->assignees as $assignee) {
            if ((int) $assignee->id !== (int) $actor->id && (int) $assignee->id !== (int) $task->created_by) {
                $assignee->notify(new TaskActivityNotification(
                    task: $task,
                    type: 'commented',
                    title: 'New Task Comment',
                    message: "{$actor->name} commented on \"{$task->title}\".",
                    actorName: $actor->name,
                    targetTab: 'incoming',
                ));
            }
        }

        return redirect()
            ->back()
            ->with('success', 'Comment posted.');
    }

    public function attachment(Request $request, TaskComment $comment)
    {
        $task = $comment->task;

        abort_if(! $task, 404, 'Task not found.');

        abort_unless(
            $task->canBeAccessedBy($request->user()),
            403,
            'You do not have permission to access this attachment.'
        );

        abort_unless(
            $comment->attachment_path,
            404,
            'Attachment not found.'
        );

        $disk = $this->resolveAttachmentDisk($comment->attachment_path);

        abort_unless(
            $disk !== null,
            404,
            'Attachment file could not be found in storage.'
        );

        $filePath = Storage::disk($disk)->path($comment->attachment_path);

        if (
            $request->boolean('inline')
            && $comment->attachment_mime
            && str_starts_with($comment->attachment_mime, 'image/')
        ) {
            return response()->file($filePath, [
                'Content-Type' => $comment->attachment_mime,
            ]);
        }

        return response()->download(
            $filePath,
            $comment->attachment_name
        );
    }

    public function destroy(Request $request, TaskComment $comment)
    {
        abort_if(
            $comment->is_system,
            403,
            'System activity logs cannot be deleted.'
        );

        $user = $request->user();
        $task = $comment->task;

        abort_if(! $task, 404, 'Task not found.');

        abort_unless(
            $user->isAdmin()
                || ($task->canBeAccessedBy($user) && (int) $comment->user_id === (int) $user->id),
            403,
            'You do not have permission to delete this comment.'
        );

        if ($comment->attachment_path) {
            $disk = $this->resolveAttachmentDisk($comment->attachment_path);
            if ($disk) {
                Storage::disk($disk)->delete($comment->attachment_path);
            }
        }

        $comment->delete();

        return redirect()
            ->back()
            ->with('success', 'Comment deleted.');
    }

    private function resolveAttachmentDisk(string $path): ?string
    {
        if (Storage::disk('local')->exists($path)) {
            return 'local';
        }

        if (Storage::disk('public')->exists($path)) {
            return 'public';
        }

        return null;
    }
}
