<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class OperatorController extends Controller
{
    public function index(): View
    {
        $operators = Admin::query()
            ->where('role', Admin::ROLE_OPERATOR)
            ->withCount('assignedChats')
            ->orderBy('name')
            ->paginate(20);

        return view('admin::operators.index', compact('operators'));
    }

    public function create(): View
    {
        return view('admin::operators.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:admins,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        Admin::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => Admin::ROLE_OPERATOR,
        ]);

        return redirect()->route('admin.operators.index')
            ->with('success', 'Operator yaratildi.');
    }

    public function edit(Admin $operator): View
    {
        abort_unless($operator->role === Admin::ROLE_OPERATOR, 404);

        return view('admin::operators.edit', compact('operator'));
    }

    public function update(Request $request, Admin $operator): RedirectResponse
    {
        abort_unless($operator->role === Admin::ROLE_OPERATOR, 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('admins', 'email')->ignore($operator->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $operator->name = $data['name'];
        $operator->email = $data['email'];

        if (! empty($data['password'])) {
            $operator->password = Hash::make($data['password']);
        }

        $operator->save();

        return redirect()->route('admin.operators.index')
            ->with('success', 'Operator yangilandi.');
    }

    public function destroy(Admin $operator): RedirectResponse
    {
        abort_unless($operator->role === Admin::ROLE_OPERATOR, 404);

        if ($operator->id === auth('admin')->id()) {
            return back()->with('error', 'O\'zingizni o\'chira olmaysiz.');
        }

        $operator->delete();

        return redirect()->route('admin.operators.index')
            ->with('success', 'Operator o\'chirildi.');
    }
}
