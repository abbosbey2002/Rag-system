<?php

namespace Modules\Telegram\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Telegram\Jobs\ProcessMessageJob;

class TelegramController extends Controller
{
    public function webhook(Request $request): Response
    {
        $update = $request->all();

        $message = $update['message'] ?? null;
        if (! $message || ! isset($message['text'])) {
            return response('ok');
        }

        $telegramChatId = $message['chat']['id'];
        $telegramUserId = (string) $message['from']['id'];
        $userName = trim(
            ($message['from']['first_name'] ?? '') . ' ' . ($message['from']['last_name'] ?? '')
        );
        $text = $message['text'];

        ProcessMessageJob::dispatch($telegramChatId, $telegramUserId, $userName, $text);

        return response('ok');
    }
}
