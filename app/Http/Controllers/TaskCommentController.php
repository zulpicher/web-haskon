<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\TaskComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TaskCommentController extends Controller
{
    public function store(Request $request, Task $task)
    {
        // Otorisasi: Hanya Admin, Pengirim, atau Penerima Task yang boleh berkomentar
        abort_unless(
            $task->canBeAccessedBy($request->user()),
            403,
            'Anda tidak memiliki izin untuk berkomentar pada task ini.'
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
                'mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx,txt,zip',
            ],
        ], [
            'comment.required' => 'Komentar wajib diisi.',
            'comment.max' => 'Komentar maksimal 5000 karakter.',
            'attachment.file' => 'Lampiran harus berupa file yang valid.',
            'attachment.max' => 'Ukuran lampiran maksimal 10 MB.',
            'attachment.mimes' => 'Format lampiran tidak didukung.',
        ]);

        $attachmentPath = null;
        $attachmentName = null;
        $attachmentMime = null;
        $attachmentSize = null;

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');

            // Simpan ke disk 'local' (privat) agar tidak bisa diakses langsung lewat /storage/...
            $attachmentPath = $file->store('task-comments', 'local');
            $attachmentName = $file->getClientOriginalName();
            $attachmentMime = $file->getMimeType();
            $attachmentSize = $file->getSize();
        }

        TaskComment::create([
            'task_id' => $task->id,
            'user_id' => $request->user()->id,
            'comment' => $validated['comment'],
            'attachment_path' => $attachmentPath,
            'attachment_name' => $attachmentName,
            'attachment_mime' => $attachmentMime,
            'attachment_size' => $attachmentSize,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Komentar berhasil ditambahkan.');
    }

    public function attachment(Request $request, TaskComment $comment)
    {
        $task = $comment->task;

        // Pastikan task induk masih ada (belum di-soft-delete) dan user berhak mengaksesnya
        abort_if(! $task, 404, 'Task tidak ditemukan.');

        abort_unless(
            $task->canBeAccessedBy($request->user()),
            403,
            'Anda tidak memiliki izin untuk mengakses lampiran ini.'
        );

        abort_unless(
            $comment->attachment_path,
            404,
            'Lampiran tidak ditemukan.'
        );

        $disk = $this->resolveAttachmentDisk($comment->attachment_path);

        abort_unless(
            $disk !== null,
            404,
            'File lampiran tidak ditemukan di penyimpanan.'
        );

        $filePath = Storage::disk($disk)->path($comment->attachment_path);

        // Jika diminta untuk preview gambar di modal (?inline=1) dan bertipe image/*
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
        $user = $request->user();
        $task = $comment->task;

        abort_if(! $task, 404, 'Task tidak ditemukan.');

        // Harus terlibat di task tersebut DAN merupakan pembuat komentar (atau Admin)
        abort_unless(
            $user->isAdmin()
                || ($task->canBeAccessedBy($user) && (int) $comment->user_id === (int) $user->id),
            403,
            'Anda tidak memiliki izin menghapus komentar ini.'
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
            ->with('success', 'Komentar berhasil dihapus.');
    }

    /**
     * Cek lokasi file di disk 'local' (baru/privat) atau 'public' (legacy).
     */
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