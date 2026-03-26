<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::withCount(['chats', 'chats as messages_count' => function ($q) {
            $q->join('messages', 'messages.chat_id', '=', 'chats.id');
        }])
            ->when($request->filled('search'), fn ($q) => $q->where('name', 'like', '%'.$request->search.'%')
                ->orWhere('telegram_id', 'like', '%'.$request->search.'%')
            )
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin::users.index', compact('users'));
    }

    public function show(User $user): View
    {
        $admin = auth('admin')->user();

        $chatsQuery = $user->chats()
            ->withCount('messages')
            ->latest();

        if ($admin && $admin->isOperator()) {
            $chatsQuery->forOperatorList($admin);
        }

        $chats = $chatsQuery->paginate(10);

        return view('admin::users.show', compact('user', 'chats'));
    }

    public function edit(User $user): View
    {
        return view('admin::users.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'telegram_id' => ['nullable', 'string', 'max:50', 'unique:users,telegram_id,'.$user->id],
        ]);

        $user->update($request->only('name', 'telegram_id'));

        return redirect()->route('admin.users.show', $user)
            ->with('success', 'Foydalanuvchi yangilandi.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $name = $user->name;
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', "«{$name}» o'chirildi.");
    }
}
