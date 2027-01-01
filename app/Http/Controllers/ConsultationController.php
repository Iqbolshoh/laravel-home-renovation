<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Services\TelegramNotifier;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    public function send(Request $request, TelegramNotifier $telegram)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
        ]);

        $validated['status'] = 'unread';

        Consultation::create($validated);

        $e = fn(string $key) => TelegramNotifier::escape($validated[$key]);
        $url = TelegramNotifier::escape(rtrim(config('app.url'), '/') . '/admin/consultations');

        $telegram->notifyAdmins(
            "📥 <b>Новая заявка на консультацию!</b>\n\n"
            . "👤 <b>Имя:</b> {$e('name')}\n"
            . "📧 <b>Email:</b> {$e('email')}\n"
            . "📱 <b>Телефон:</b> {$e('phone')}\n\n"
            . "🔗 <b>Открыть заявку:</b> <a href=\"{$url}\">Смотреть в админке</a>"
        );

        return response()->json([
            'success' => true,
            'message' => 'Ваш запрос успешно отправлен!',
        ]);
    }
}
