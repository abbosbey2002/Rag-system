<?php

namespace Modules\Admin\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectOperatorsFromAdminOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        $admin = auth('admin')->user();

        if ($admin && $admin->isOperator()) {
            return redirect()->route('admin.chats.index');
        }

        return $next($request);
    }
}
