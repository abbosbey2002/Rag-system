<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;

class MessageController extends Controller
{
    public function destroy(Chat $chat, Message $message): RedirectResponse
    {
        $admin = auth('admin')->user();

        abort_unless($chat->accessibleBy($admin), 403);
        abort_if($message->chat_id !== $chat->id, 404);

        $message->delete();

        return back()->with('success', 'Xabar o\'chirildi.');
    }

    public function destroyAll(Chat $chat): RedirectResponse
    {
        abort_unless(auth('admin')->user()->isSuperAdmin(), 403);

        $chat->messages()->delete();

        return back()->with('success', 'Barcha xabarlar o\'chirildi.');
    }
}
