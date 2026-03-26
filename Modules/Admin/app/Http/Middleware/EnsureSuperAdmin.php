<?php

namespace Modules\Admin\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSuperAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $admin = auth('admin')->user();

        if (! $admin || ! $admin->isSuperAdmin()) {
            abort(Response::HTTP_FORBIDDEN, 'Faqat super admin uchun.');
        }

        return $next($request);
    }
}
