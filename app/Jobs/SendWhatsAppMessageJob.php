<?php

namespace App\Jobs;

use App\Models\SystemSetting;
use App\Models\WhatsappLog;
use App\Services\WhatsAppService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendWhatsAppMessageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;

    public int $timeout = 45;

    public function __construct(
        public string $phone,
        public string $message,
        public string $module = 'General',
        public ?string $recipientName = null,
    ) {}

    public function handle(WhatsAppService $whatsApp): void
    {
        if (! SystemSetting::getBool('whatsapp_enabled', true)) {
            return;
        }

        $result = $whatsApp->sendMessage($this->phone, $this->message);

        WhatsappLog::record(
            phone: $result['to'] ?? $this->phone,
            message: $this->message,
            status: ($result['ok'] ?? false) ? 'sent' : 'failed',
            module: $this->module,
            recipientName: $this->recipientName,
            errorMessage: $result['error'] ?? null,
        );
    }
}
