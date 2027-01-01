<?php

namespace App\Services;

use App\Models\TelegramBotUser;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Sends an HTML message to every chat ID listed in the admin panel.
 *
 * A missing token or an unreachable Telegram API must never break the
 * public forms: the request is already saved, so failures are only logged.
 */
class TelegramNotifier
{
    public function notifyAdmins(string $html): void
    {
        $token = config('services.telegram.bot_token');

        if (blank($token)) {
            return;
        }

        foreach (TelegramBotUser::pluck('chat_id') as $chatId) {
            try {
                $response = Http::timeout(5)
                    ->post("https://api.telegram.org/bot{$token}/sendMessage", [
                        'chat_id' => $chatId,
                        'text' => $html,
                        'parse_mode' => 'HTML',
                        'disable_web_page_preview' => true,
                    ]);

                if ($response->failed()) {
                    Log::warning('Telegram notification was rejected.', [
                        'chat_id' => $chatId,
                        'status' => $response->status(),
                    ]);
                }
            } catch (Throwable $e) {
                // Log the exception class only: the message contains the bot token in the URL.
                Log::warning('Telegram notification failed.', [
                    'chat_id' => $chatId,
                    'error' => $e::class,
                ]);
            }
        }
    }

    /**
     * Escapes user input for Telegram's HTML parse mode.
     */
    public static function escape(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
