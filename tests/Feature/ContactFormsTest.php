<?php

namespace Tests\Feature;

use App\Models\Consultation;
use App\Models\Message;
use App\Models\TelegramBotUser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ContactFormsTest extends TestCase
{
    use RefreshDatabase;

    private function validMessage(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Alex',
            'number' => '+7 (999) 123-45-67',
            'email' => 'alex@example.com',
            'message' => 'Hello',
        ], $overrides);
    }

    public function test_consultation_is_saved_without_a_bot_token(): void
    {
        config(['services.telegram.bot_token' => null]);
        Http::fake();

        $this->postJson('/consultation', [
            'name' => 'Alex',
            'email' => 'alex@example.com',
            'phone' => '+7 (999) 123-45-67',
        ])->assertOk()->assertJson(['success' => true]);

        $this->assertDatabaseHas('consultations', ['email' => 'alex@example.com', 'status' => 'unread']);
        Http::assertNothingSent();
    }

    public function test_invalid_consultation_returns_json_errors(): void
    {
        $before = Consultation::count();

        $this->postJson('/consultation', ['name' => '', 'email' => 'nope', 'phone' => ''])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'phone']);

        $this->assertSame($before, Consultation::count());
    }

    public function test_message_phone_format_is_validated(): void
    {
        $this->postJson('/message-send', $this->validMessage(['number' => '12345']))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['number']);
    }

    public function test_user_input_is_escaped_in_telegram_html(): void
    {
        config(['services.telegram.bot_token' => 'test-token']);
        TelegramBotUser::create(['chat_id' => '12345']);
        Http::fake(['api.telegram.org/*' => Http::response(['ok' => true])]);

        $this->postJson('/message-send', $this->validMessage([
            'name' => '<b>Bob</b> & Co',
            'message' => '<a href="https://evil.test">click</a>',
        ]))->assertOk();

        Http::assertSent(function (Request $request) {
            $text = $request['text'];

            return (string) $request['chat_id'] === '12345'
                && str_contains($text, '&lt;b&gt;Bob&lt;/b&gt; &amp; Co')
                && ! str_contains($text, 'href="https://evil.test"');
        });
    }

    public function test_telegram_outage_does_not_break_the_form(): void
    {
        config(['services.telegram.bot_token' => 'test-token']);
        TelegramBotUser::create(['chat_id' => '12345']);
        Http::fake(fn () => throw new ConnectionException('timeout'));

        $before = Message::count();

        $this->postJson('/message-send', $this->validMessage())->assertOk();

        $this->assertSame($before + 1, Message::count());
    }

    public function test_forms_are_rate_limited(): void
    {
        config(['services.telegram.bot_token' => null]);

        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/message-send', $this->validMessage())->assertOk();
        }

        $this->postJson('/message-send', $this->validMessage())->assertStatus(429);
    }
}
