<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\DocumentChunk;
use App\Models\Message;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin::dashboard', [
            'stats' => [
                'documents' => Document::count(),
                'chunks' => DocumentChunk::count(),
                'users' => User::whereNotNull('telegram_id')->count(),
                'messages' => Message::count(),
            ],
        ]);
    }
}
