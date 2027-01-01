<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Services\TelegramNotifier;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function send(Request $request, TelegramNotifier $telegram)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'number' => 'required|string|max:20|regex:/^\+7 \(\d{3}\) \d{3}-\d{2}-\d{2}$/',
            'email' => 'required|email|max:255',
            'message' => 'required|string|max:1000',
        ]);

        $validated['status'] = 'unread';

        Message::create($validated);

        $e = fn(string $key) => TelegramNotifier::escape($validated[$key]);
        $url = TelegramNotifier::escape(rtrim(config('app.url'), '/') . '/admin/messages');

        $telegram->notifyAdmins(
            "📨 <b>Новое сообщение получено!</b>\n\n"
            . "👤 <b>Имя:</b> {$e('name')}\n"
            . "📱 <b>Номер:</b> {$e('number')}\n"
            . "📧 <b>Email:</b> {$e('email')}\n"
            . "📝 <b>Сообщение:</b> {$e('message')}\n"
            . "🔗 <b>Открыть:</b> <a href=\"{$url}\">Перейти к сообщению</a>"
        );

        return response()->json([
            'success' => true,
            'message' => 'Форма успешно отправлена! 😊',
        ]);
    }
}
