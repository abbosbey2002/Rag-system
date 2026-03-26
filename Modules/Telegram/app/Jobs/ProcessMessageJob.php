<?php

namespace Modules\Telegram\Jobs;

use App\Models\Chat;
use App\Models\Message;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Modules\Rag\Services\OpenAIService;
use Modules\Rag\Services\RagService;
use Modules\Telegram\Services\TelegramService;

class ProcessMessageJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 60;

    public int $backoff = 10;

    public function __construct(
        private string|int $telegramChatId,
        private string $telegramUserId,
        private string $userName,
        private string $text,
    ) {}

    public function handle(OpenAIService $openai, RagService $rag, TelegramService $telegram): void
    {
        $user = User::firstOrCreate(
            ['telegram_id' => (string) $this->telegramUserId],
            ['name' => $this->userName],
        );

        $chat = $user->latestChat ?? Chat::create(['user_id' => $user->id]);

        if ($chat->status === Chat::STATUS_CLOSED) {
            $chat->update(['status' => Chat::STATUS_OPEN]);
        }

        Message::create([
            'chat_id' => $chat->id,
            'role' => 'user',
            'content' => $this->text,
        ]);

        $chunks = $rag->getRelevantChunks($this->text);
        $messages = $rag->buildPrompt($this->text, $chunks);
        $answer = $openai->chat($messages);

        Message::create([
            'chat_id' => $chat->id,
            'role' => 'assistant',
            'content' => $answer,
        ]);

        $telegram->sendMessage($this->telegramChatId, $answer);
    }
}
