<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Chat;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ChatController extends Controller
{
    public function index(Request $request): View
    {
        $admin = auth('admin')->user();

        $query = Chat::query()
            ->with(['user', 'operator'])
            ->withCount('messages')
            ->forOperatorList($admin)
            ->status($request->string('status')->toString());

        if ($request->boolean('mine')) {
            $query->mine($admin);
        }

        $sort = $request->string('sort', 'activity')->toString();
        match ($sort) {
            'created' => $query->orderByDesc('chats.created_at'),
            'messages' => $query->orderByDesc('messages_count'),
            default => $query->orderByDesc('chats.updated_at'),
        };

        $chats = $query->paginate(20)->withQueryString();

        $operators = $admin->isSuperAdmin()
            ? Admin::query()->where('role', Admin::ROLE_OPERATOR)->orderBy('name')->get()
            : collect();

        return view('admin::chats.index', compact('chats', 'operators', 'sort'));
    }

    public function show(Request $request, Chat $chat): View
    {
        $admin = auth('admin')->user();

        abort_unless($chat->accessibleBy($admin), 403);

        $chat->load('user', 'operator');

        $perPage = 50;
        $total = $chat->messages()->count();
        $lastPage = max(1, (int) ceil($total / $perPage));
        $page = (int) $request->get('page', $lastPage);
        $page = max(1, min($page, $lastPage));

        $messages = $chat->messages()
            ->orderBy('created_at')
            ->paginate($perPage, ['*'], 'page', $page);

        $operators = $admin->isSuperAdmin()
            ? Admin::query()->where('role', Admin::ROLE_OPERATOR)->orderBy('name')->get()
            : collect();

        return view('admin::chats.show', compact('chat', 'messages', 'operators'));
    }

    public function destroy(Chat $chat): RedirectResponse
    {
        abort_unless(auth('admin')->user()->isSuperAdmin(), 403);

        $chat->delete();

        return redirect()->route('admin.chats.index')
            ->with('success', 'Chat o\'chirildi.');
    }

    public function assign(Request $request, Chat $chat): RedirectResponse
    {
        abort_unless(auth('admin')->user()->isSuperAdmin(), 403);

        $raw = $request->input('operator_id');
        $request->merge([
            'operator_id' => ($raw === '' || $raw === null) ? null : (int) $raw,
        ]);

        $data = $request->validate([
            'operator_id' => ['nullable', 'integer', 'exists:admins,id'],
        ]);

        if ($data['operator_id'] !== null) {
            $op = Admin::query()->whereKey($data['operator_id'])->firstOrFail();
            abort_unless($op->role === Admin::ROLE_OPERATOR, 422);
        }

        $chat->update([
            'operator_id' => $data['operator_id'],
        ]);

        return back()->with('success', 'Operator tayinlandi.');
    }

    public function take(Chat $chat): RedirectResponse
    {
        $admin = auth('admin')->user();

        abort_unless($admin->isOperator(), 403);
        abort_unless($chat->accessibleBy($admin), 403);
        abort_unless($chat->operator_id === null, 403);

        $chat->update(['operator_id' => $admin->id]);

        return back()->with('success', 'Chat sizga biriktirildi.');
    }

    public function updateStatus(Request $request, Chat $chat): RedirectResponse
    {
        $admin = auth('admin')->user();

        abort_unless($chat->accessibleBy($admin), 403);

        $data = $request->validate([
            'status' => ['required', 'string', Rule::in([Chat::STATUS_OPEN, Chat::STATUS_PENDING, Chat::STATUS_CLOSED])],
        ]);

        $chat->update(['status' => $data['status']]);

        return back()->with('success', 'Chat holati yangilandi.');
    }
}
