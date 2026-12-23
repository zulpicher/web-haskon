<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Throwable;

class WhatsAppService
{
    private function client(?int $timeout = null): PendingRequest
    {
        return Http::baseUrl((string) config('haskon.whatsapp.url'))
            ->withHeaders([
                'X-API-Key' => (string) config('haskon.whatsapp.key'),
                'Accept' => 'application/json',
            ])
            ->timeout($timeout ?? (int) config('haskon.whatsapp.timeout', 25));
    }

    /**
     * Ambil status bot & gambar QR Code dari container haskon_wa.
     */
    public function getStatus(int $timeout = 4): array
    {
        try {
            $response = $this->client($timeout)->get('/status');

            if ($response->successful()) {
                return $response->json();
            }

            return [
                'ok' => false,
                'state' => 'unreachable',
                'connected' => false,
                'user' => null,
                'qr' => null,
                'last_error' => $response->json('error') ?? 'Gateway returned HTTP ' . $response->status(),
            ];
        } catch (Throwable $e) {
            return [
                'ok' => false,
                'state' => 'unreachable',
                'connected' => false,
                'user' => null,
                'qr' => null,
                'last_error' => 'Cannot reach wa-service container (check if haskon_wa is running).',
            ];
        }
    }

    /**
     * Kirim pesan teks WhatsApp via container haskon_wa.
     *
     * @return array{ok: bool, to?: string, message_id?: ?string, error?: string}
     */
    public function sendMessage(string $phone, string $message): array
    {
        $normalized = User::normalizePhone($phone);

        if (! $normalized) {
            return [
                'ok' => false,
                'error' => 'Invalid recipient WhatsApp number.',
            ];
        }

        try {
            $response = $this->client()->post('/send', [
                'phone' => $normalized,
                'message' => $message,
            ]);

            $data = $response->json() ?? [];

            if ($response->successful() && ($data['ok'] ?? false)) {
                return [
                    'ok' => true,
                    'to' => $data['to'] ?? $normalized,
                    'message_id' => $data['message_id'] ?? null,
                ];
            }

            return [
                'ok' => false,
                'to' => $normalized,
                'error' => $data['error'] ?? ('Gateway HTTP ' . $response->status()),
            ];
        } catch (Throwable $e) {
            return [
                'ok' => false,
                'to' => $normalized,
                'error' => 'WhatsApp Gateway unreachable: ' . $e->getMessage(),
            ];
        }
    }

    public function logout(): array
    {
        try {
            $response = $this->client(10)->post('/logout');

            return $response->json() ?? ['ok' => $response->successful()];
        } catch (Throwable $e) {
            return [
                'ok' => false,
                'error' => 'Could not reach WhatsApp service: ' . $e->getMessage(),
            ];
        }
    }

    public function reconnect(): array
    {
        try {
            $response = $this->client(8)->post('/reconnect');

            return $response->json() ?? ['ok' => $response->successful()];
        } catch (Throwable $e) {
            return [
                'ok' => false,
                'error' => 'Could not reach WhatsApp service: ' . $e->getMessage(),
            ];
        }
    }
}
