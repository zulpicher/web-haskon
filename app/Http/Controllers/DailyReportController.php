<?php

namespace App\Http\Controllers;

use App\Http\Requests\DailyReportRequest;
use App\Models\DailyReport;
use App\Models\DailyReportAttachment;
use App\Models\Group;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DailyReportController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $isAdmin = $user->isAdmin();

        $query = DailyReport::with([
            'user.groups',
            'reviewer',
            'attachments',
        ]);

        if (! $isAdmin) {
            $query->where('user_id', $user->id);
        } else {
            if ($request->filled('group_id')) {
                $query->whereHas(
                    'user.groups',
                    fn (Builder $q) => $q->where('groups.id', $request->group_id)
                );
            }

            if ($request->filled('user_id')) {
                $query->where('user_id', $request->user_id);
            }
        }

        if ($request->filled('start_date')) {
            $query->whereDate('report_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('report_date', '<=', $request->end_date);
        }

        if ($request->filled('review_status')) {
            if ($request->review_status === 'reviewed') {
                $query->whereNotNull('reviewed_at');
            } elseif ($request->review_status === 'pending') {
                $query->whereNull('reviewed_at');
            }
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->search);

            $query->where(function (Builder $sub) use ($search, $isAdmin) {
                $sub->where('activities', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('obstacles', 'like', "%{$search}%")
                    ->orWhere('next_plan', 'like', "%{$search}%");

                if ($isAdmin) {
                    $sub->orWhereHas(
                        'user',
                        fn (Builder $u) => $u->where('name', 'like', "%{$search}%")
                    );
                }
            });
        }

        $reports = $query
            ->orderByDesc('report_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        // Data laporan hari ini milik user yang sedang login
        $myTodayReport = DailyReport::with('attachments')
            ->where('user_id', $user->id)
            ->whereDate('report_date', today())
            ->first();

        $startOfMonth = now()->startOfMonth();
        $endOfMonth = now()->endOfMonth();

        // Ringkasan Statistik (Menyesuaikan Role Admin vs Karyawan)
        if ($isAdmin) {
            $employeeBase = User::where('role', '!=', 'admin');
            if ((clone $employeeBase)->count() === 0) {
                $employeeBase = User::query();
            }

            $submittedTodayUserIds = DailyReport::whereDate('report_date', today())
                ->pluck('user_id');

            $missingUsersToday = (clone $employeeBase)
                ->whereNotIn('id', $submittedTodayUserIds)
                ->orderBy('name')
                ->get(['id', 'name']);

            $summary = [
                'is_admin' => true,
                'total_employees' => (clone $employeeBase)->count(),
                'today_submitted' => DailyReport::whereDate('report_date', today())->count(),
                'missing_count' => $missingUsersToday->count(),
                'missing_users' => $missingUsersToday,
                'unreviewed_count' => DailyReport::whereNull('reviewed_at')->count(),
                'monthly_total' => DailyReport::whereBetween('report_date', [$startOfMonth, $endOfMonth])->count(),
            ];

            $groups = Group::orderBy('name')->get(['id', 'name']);
            $users = User::orderBy('name')->get(['id', 'name']);
        } else {
            $summary = [
                'is_admin' => false,
                'has_reported_today' => $myTodayReport !== null,
                'monthly_total' => DailyReport::where('user_id', $user->id)
                    ->whereBetween('report_date', [$startOfMonth, $endOfMonth])
                    ->count(),
                'reviewed_total' => DailyReport::where('user_id', $user->id)
                    ->whereBetween('report_date', [$startOfMonth, $endOfMonth])
                    ->whereNotNull('reviewed_at')
                    ->count(),
            ];

            $groups = collect();
            $users = collect();
        }

        // Daftar task aktif / selesai hari ini untuk fitur "Tarik Task Hari Ini"
        $todayTasks = Task::whereHas(
            'assignees',
            fn (Builder $q) => $q->where('users.id', $user->id)
        )
            ->where(function (Builder $q) {
                $q->where('status', 'in_progress')
                    ->orWhere(function (Builder $sub) {
                        $sub->where('status', 'completed')
                            ->whereDate('updated_at', today());
                    });
            })
            ->orderByRaw("FIELD(status, 'completed', 'in_progress')")
            ->get(['id', 'title', 'status']);

        return view('daily-reports.index', compact(
            'reports',
            'summary',
            'myTodayReport',
            'groups',
            'users',
            'todayTasks'
        ));
    }

    public function store(DailyReportRequest $request)
    {
        $user = $request->user();
        $validated = $request->validated();

        $report = DailyReport::create([
            'user_id' => $user->id,
            'report_date' => $validated['report_date'],
            'location' => $validated['location'] ?? null,
            'activities' => $validated['activities'],
            'obstacles' => $validated['obstacles'] ?? null,
            'next_plan' => $validated['next_plan'] ?? null,
        ]);

        $this->storeAttachments($request, $report);

        return redirect()
            ->route('daily-reports.index')
            ->with('success', 'Daily report berhasil disimpan.');
    }

    public function update(DailyReportRequest $request, DailyReport $dailyReport)
    {
        abort_unless(
            $dailyReport->canBeModifiedBy($request->user()),
            403,
            'Laporan ini sudah terkunci atau Anda tidak memiliki izin untuk mengeditnya.'
        );

        $validated = $request->validated();

        $dailyReport->update([
            'report_date' => $validated['report_date'],
            'location' => $validated['location'] ?? null,
            'activities' => $validated['activities'],
            'obstacles' => $validated['obstacles'] ?? null,
            'next_plan' => $validated['next_plan'] ?? null,
        ]);

        // Hapus lampiran lama yang dicentang untuk dihapus saat edit
        if (! empty($validated['remove_attachments'])) {
            $attachmentsToDelete = $dailyReport->attachments()
                ->whereIn('id', $validated['remove_attachments'])
                ->get();

            foreach ($attachmentsToDelete as $attachment) {
                if (Storage::disk('local')->exists($attachment->file_path)) {
                    Storage::disk('local')->delete($attachment->file_path);
                }
                $attachment->delete();
            }
        }

        $this->storeAttachments($request, $dailyReport);

        return redirect()
            ->back()
            ->with('success', 'Daily report berhasil diperbarui.');
    }

    public function destroy(Request $request, DailyReport $dailyReport)
    {
        abort_unless(
            $dailyReport->canBeModifiedBy($request->user()),
            403,
            'Laporan ini sudah terkunci atau Anda tidak memiliki izin untuk menghapusnya.'
        );

        $dailyReport->loadMissing('attachments');

        foreach ($dailyReport->attachments as $attachment) {
            if (Storage::disk('local')->exists($attachment->file_path)) {
                Storage::disk('local')->delete($attachment->file_path);
            }
        }

        $dailyReport->delete();

        return redirect()
            ->back()
            ->with('success', 'Daily report berhasil dihapus.');
    }

    public function toggleReview(Request $request, DailyReport $dailyReport)
    {
        $actor = $request->user();

        abort_unless(
            $actor->isAdmin(),
            403,
            'Hanya Admin yang dapat menandai pemeriksaan laporan.'
        );

        if ($dailyReport->isReviewed()) {
            $dailyReport->update([
                'reviewed_by' => null,
                'reviewed_at' => null,
            ]);

            return redirect()
                ->back()
                ->with('success', 'Status pemeriksaan laporan dibatalkan.');
        }

        $dailyReport->update([
            'reviewed_by' => $actor->id,
            'reviewed_at' => now(),
        ]);

        return redirect()
            ->back()
            ->with('success', 'Laporan ditandai sudah diperiksa.');
    }

    public function showAttachment(Request $request, DailyReportAttachment $attachment)
    {
        $report = $attachment->dailyReport;

        abort_if(! $report, 404, 'Laporan tidak ditemukan.');

        abort_unless(
            $report->canBeViewedBy($request->user()),
            403,
            'Anda tidak memiliki izin untuk melihat lampiran ini.'
        );

        abort_unless(
            Storage::disk('local')->exists($attachment->file_path),
            404,
            'File foto tidak ditemukan di penyimpanan.'
        );

        $fullPath = Storage::disk('local')->path($attachment->file_path);

        if ($request->boolean('download')) {
            return response()->download($fullPath, $attachment->file_name);
        }

        return response()->file($fullPath, [
            'Content-Type' => $attachment->file_mime,
        ]);
    }

    private function storeAttachments(Request $request, DailyReport $report): void
    {
        if (! $request->hasFile('attachments')) {
            return;
        }

        foreach ($request->file('attachments') as $file) {
            $storedPath = $file->store('daily-reports', 'local');

            $report->attachments()->create([
                'file_path' => $storedPath,
                'file_name' => $file->getClientOriginalName(),
                'file_mime' => $file->getMimeType(),
                'file_size' => $file->getSize(),
            ]);
        }
    }
}