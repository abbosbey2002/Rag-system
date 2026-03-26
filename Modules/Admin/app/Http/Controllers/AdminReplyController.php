<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Modules\Telegram\Services\TelegramService;

class AdminReplyController extends Controller
{
    public function reply(Request $request, Chat $chat): RedirectResponse
    {
        abort_unless($chat->accessibleBy(auth('admin')->user()), 403);

        $request->validate([
            'content' => ['required', 'string', 'max:4096'],
        ]);

        $text = trim($request->input('content'));

        // Save admin message to DB
        Message::create([
            'chat_id' => $chat->id,
            'role' => 'admin',
            'content' => $text,
        ]);

        // Send to Telegram
        $telegramId = $chat->user->telegram_id;

        if ($telegramId) {
            app(TelegramService::class)->sendMessage($telegramId, $text);
        }

        return back()->with('success', 'Xabar yuborildi.');
    }
}
