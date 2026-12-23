<?php

namespace App\Notifications\Channels;

use App\Jobs\SendWhatsAppMessageJob;
use App\Models\SystemSetting;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class WhatsAppChannel
{
    /**
     * Jembatan notifikasi lintas modul (Task, Daily Report, Cash Book, Inventory, dll).
     */
    public function send(object $notifiable, Notification $notification): void
    {
        if (! method_exists($notification, 'toWhatsapp')) {
            return;
        }

        if (! SystemSetting::getBool('whatsapp_enabled', true)) {
            return;
        }

        $phone = method_exists($notifiable, 'routeNotificationFor')
            ? $notifiable->routeNotificationFor('whatsapp', $notification)
            : ($notifiable->phone ?? null);

        if (blank($phone)) {
            return;
        }

        $payload = $notification->toWhatsapp($notifiable);

        if (blank($payload)) {
            return;
        }

        if (is_array($payload)) {
            $message = trim((string) ($payload['message'] ?? ''));
            $module = (string) ($payload['module'] ?? $this->guessModuleName($notification));
        } else {
            $message = trim((string) $payload);
            $module = $this->guessModuleName($notification);
        }

        if ($message === '') {
            return;
        }

        SendWhatsAppMessageJob::dispatch(
            phone: (string) $phone,
            message: $message,
            module: $module,
            recipientName: $notifiable->name ?? null,
        );
    }

    private function guessModuleName(Notification $notification): string
    {
        $base = class_basename($notification);
        $clean = preg_replace('/Notification$/', '', $base) ?: $base;

        return Str::headline($clean);
    }
}
