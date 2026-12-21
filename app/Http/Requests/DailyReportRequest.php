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
                        'A daily report can have up to 3 photo attachments in total.'
                    );
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'report_date.required' => 'Report date is required.',
            'report_date.date' => 'Please enter a valid report date.',
            'report_date.before_or_equal' => 'Report date cannot be in the future.',
            'report_date.after_or_equal' => 'Reports can only be submitted for today or yesterday.',
            'report_date.unique' => 'A report for this date already exists. Please edit your existing report.',
            'location.max' => 'Site / location may not exceed 150 characters.',
            'activities.required' => "Today's activities are required.",
            'activities.max' => 'Activities may not exceed 5000 characters.',
            'obstacles.max' => 'Issues / obstacles may not exceed 3000 characters.',
            'next_plan.max' => "Tomorrow's plan may not exceed 3000 characters.",
            'attachments.max' => 'You may upload up to 3 photos.',
            'attachments.*.mimes' => 'Attachments must be images (JPG, PNG, or WEBP).',
            'attachments.*.max' => 'Each photo may not exceed 5 MB.',
        ];
    }
}
