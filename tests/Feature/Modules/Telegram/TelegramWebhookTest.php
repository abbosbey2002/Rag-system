<?php

namespace Tests\Feature\Modules\Telegram;

use Illuminate\Support\Facades\Queue;
use Modules\Telegram\Jobs\ProcessMessageJob;
use Tests\TestCase;

class TelegramWebhookTest extends TestCase
{
    public function test_webhook_returns_ok_without_dispatching_when_no_text_message(): void
    {
        Queue::fake();

        $response = $this->postJson('/api/telegram/webhook', [
            'update_id' => 1,
        ]);

        $response->assertOk();
        $response->assertSee('ok');
        Queue::assertNothingPushed();
    }

    public function test_webhook_dispatches_job_for_text_message(): void
    {
        Queue::fake();

        $response = $this->postJson('/api/telegram/webhook', [
            'message' => [
                'message_id' => 10,
                'text' => 'Salom',
                'chat' => ['id' => 999001],
                'from' => [
                    'id' => 5001,
                    'first_name' => 'Ali',
                    'last_name' => 'Valiyev',
                ],
            ],
        ]);

        $response->assertOk();
        Queue::assertPushed(ProcessMessageJob::class);
    }
}
