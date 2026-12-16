<?php

namespace App\Http\Requests;

use App\Models\DailyReport;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class DailyReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        /** @var DailyReport|null $dailyReport */
        $dailyReport = $this->route('dailyReport');
        $actor = $this->user();
        $targetUserId = $dailyReport ? $dailyReport->user_id : $actor->id;

        $dateRules = [
            'required',
            'date',
            'before_or_equal:today',
            Rule::unique('daily_reports', 'report_date')
                ->where(fn ($query) => $query->where('user_id', $targetUserId))
                ->ignore($dailyReport?->id),
        ];

        if (! $actor->isAdmin()) {
            $dateRules[] = 'after_or_equal:' . today()->subDay()->toDateString();
        }

        return [
            'report_date' => $dateRules,
            'location' => ['nullable', 'string', 'max:150'],
            'activities' => ['required', 'string', 'max:5000'],
            'obstacles' => ['nullable', 'string', 'max:3000'],
            'next_plan' => ['nullable', 'string', 'max:3000'],
            'attachments' => ['nullable', 'array', 'max:3'],
            'attachments.*' => [
                'file',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'remove_attachments' => ['nullable', 'array'],
            'remove_attachments.*' => ['integer'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                /** @var DailyReport|null $dailyReport */
                $dailyReport = $this->route('dailyReport');

                if (! $dailyReport) {
                    return;
                }

                $existingIds = $dailyReport->attachments()->pluck('id')->all();
                $removedIds = collect($this->input('remove_attachments', []))
                    ->map(fn ($id) => (int) $id)
                    ->intersect($existingIds)
                    ->all();

                $remainingCount = count($existingIds) - count($removedIds);
                $newFilesCount = count($this->file('attachments', []));

                if (($remainingCount + $newFilesCount) > 3) {
                    $validator->errors()->add(
                        'attachments',
                        'Total foto bukti dalam satu laporan maksimal 3 file.'
                    );
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'report_date.required' => 'Tanggal laporan wajib diisi.',
            'report_date.date' => 'Format tanggal laporan tidak valid.',
            'report_date.before_or_equal' => 'Tanggal laporan tidak boleh melebihi hari ini.',
            'report_date.after_or_equal' => 'Laporan hanya dapat diisi untuk hari ini atau kemarin (H-1).',
            'report_date.unique' => 'Laporan untuk tanggal tersebut sudah ada. Silakan edit laporan yang sudah dibuat.',
            'location.max' => 'Lokasi kerja maksimal 150 karakter.',
            'activities.required' => 'Kegiatan / pekerjaan hari ini wajib diisi.',
            'activities.max' => 'Rincian kegiatan maksimal 5000 karakter.',
            'obstacles.max' => 'Catatan kendala maksimal 3000 karakter.',
            'next_plan.max' => 'Rencana besok maksimal 3000 karakter.',
            'attachments.max' => 'Maksimal 3 foto bukti yang dapat diunggah.',
            'attachments.*.mimes' => 'Lampiran harus berupa gambar (JPG, PNG, atau WEBP).',
            'attachments.*.max' => 'Ukuran setiap foto maksimal 5 MB.',
        ];
    }
}